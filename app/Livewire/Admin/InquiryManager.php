<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Mail\CommunityInquiryReplyMail;
use App\Models\CommunityInquiry;
use App\Models\CommunityInquiryReply;
use App\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Throwable;

class InquiryManager extends AdministrationComponent
{
    protected const string PERMISSION = 'governance.advisories';

    protected const array FILTERS = ['search', 'status', 'topic'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: 'all')]
    public string $topic = 'all';

    #[Locked]
    public ?int $selectedInquiryId = null;

    public string $replyMessage = '';

    public bool $markResolvedOnReply = true;

    public function resetFilters(): void
    {
        $this->clearFilters();
    }

    public function viewInquiry(int $inquiryId): void
    {
        $inquiry = CommunityInquiry::find($inquiryId);
        if (! $inquiry) {
            return;
        }

        $this->selectedInquiryId = $inquiry->id;
        $this->replyMessage = '';
        $this->markResolvedOnReply = true;
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'viewInquiryModal');
    }

    public function sendReply(): void
    {
        if (! $this->selectedInquiryId) {
            return;
        }

        $validated = $this->validate([
            'replyMessage' => ['required', 'string', 'min:5', 'max:3000'],
        ], [
            'replyMessage.required' => 'Please write a reply message before sending.',
            'replyMessage.min' => 'Your reply must be at least 5 characters.',
        ]);

        $inquiry = CommunityInquiry::find($this->selectedInquiryId);
        if (! $inquiry) {
            return;
        }

        $replyText = trim($validated['replyMessage']);
        $responder = Auth::user();
        $responderName = $responder?->name ?? 'BN1 HOA Administration';
        $oldStatus = $inquiry->status;

        $nextStatus = $this->markResolvedOnReply
            ? CommunityInquiry::STATUS_RESOLVED
            : ($inquiry->status === CommunityInquiry::STATUS_OPEN ? CommunityInquiry::STATUS_IN_PROGRESS : $inquiry->status);

        DB::transaction(function () use ($inquiry, $replyText, $responder, $responderName, $oldStatus, $nextStatus): void {
            if ($inquiry->replies()->doesntExist() && is_string($inquiry->admin_reply) && trim($inquiry->admin_reply) !== '') {
                $legacy = new CommunityInquiryReply([
                    'community_inquiry_id' => $inquiry->id,
                    'user_id' => $inquiry->replied_by,
                    'sender_type' => CommunityInquiryReply::SENDER_ADMIN,
                    'sender_name' => $inquiry->repliedBy?->name ?? 'BN1 HOA Administration',
                    'message' => $inquiry->admin_reply,
                ]);
                $legacy->created_at = $inquiry->replied_at ?? $inquiry->updated_at ?? now();
                $legacy->updated_at = $legacy->created_at;
                $legacy->save();
            }

            $inquiry->update([
                'admin_reply' => $replyText,
                'replied_by' => $responder?->id,
                'replied_at' => now(),
                'status' => $nextStatus,
            ]);

            $inquiry->replies()->create([
                'user_id' => $responder?->id,
                'sender_type' => CommunityInquiryReply::SENDER_ADMIN,
                'sender_name' => $responderName,
                'message' => $replyText,
            ]);

            AuditLogger::log(
                action: 'community_inquiry.reply',
                description: "Replied to inquiry [{$inquiry->reference_code}] from {$inquiry->name}.",
                module: 'Inquiries',
                auditable: $inquiry,
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => $nextStatus, 'replied_at' => now()->toIso8601String()],
            );
        });

        $emailSent = false;
        if (is_string($inquiry->email) && filter_var($inquiry->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($inquiry->email)->send(new CommunityInquiryReplyMail(
                    inquiry: $inquiry->fresh(),
                    replyMessage: $replyText,
                    responderName: $responderName,
                ));
                $emailSent = true;
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        $this->replyMessage = '';
        $this->resetValidation();

        if ($emailSent) {
            $this->dispatch('notify', type: 'success', message: "Reply saved and emailed to {$inquiry->email} ({$inquiry->reference_code}).");
        } else {
            $this->dispatch('notify', type: 'warning', message: "Reply saved for {$inquiry->reference_code}, but the email could not be delivered. Check mail logs.");
        }
    }

    public function updateStatus(int $inquiryId, string $newStatus): void
    {
        if (! in_array($newStatus, [
            CommunityInquiry::STATUS_OPEN,
            CommunityInquiry::STATUS_IN_PROGRESS,
            CommunityInquiry::STATUS_RESOLVED,
        ], true)) {
            return;
        }

        $inquiry = CommunityInquiry::find($inquiryId);
        if (! $inquiry || $inquiry->status === $newStatus) {
            return;
        }

        $oldStatus = $inquiry->status;
        $inquiry->update(['status' => $newStatus]);

        AuditLogger::log(
            action: 'community_inquiry.status_update',
            description: "Updated inquiry [{$inquiry->reference_code}] status from {$oldStatus} to {$newStatus}.",
            module: 'Inquiries',
            auditable: $inquiry,
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => $newStatus],
        );

        $label = ucwords(str_replace('_', ' ', $newStatus));
        $this->dispatch('notify', type: 'success', message: "Inquiry {$inquiry->reference_code} marked as {$label}.");
    }

    public function deleteInquiry(int $inquiryId): void
    {
        $inquiry = CommunityInquiry::find($inquiryId);
        if (! $inquiry) {
            return;
        }

        $code = $inquiry->reference_code;
        $oldValues = $inquiry->only(['reference_code', 'name', 'email', 'topic', 'status']);
        $inquiry->delete();

        AuditLogger::log(
            action: 'community_inquiry.delete',
            description: "Deleted community inquiry [{$code}].",
            module: 'Inquiries',
            auditable: $inquiry,
            oldValues: $oldValues,
        );

        if ($this->selectedInquiryId === $inquiryId) {
            $this->selectedInquiryId = null;
            $this->dispatch('ui-modal-close', id: 'viewInquiryModal');
        }

        $this->dispatch('notify', type: 'success', message: "Inquiry {$code} deleted.");
    }

    public function render(): View
    {
        $this->actor();

        $query = CommunityInquiry::query()->with('repliedBy')->latest('created_at')->latest('id');

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($builder) use ($term): void {
                $builder->where('reference_code', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('message', 'like', $term);
            });
        }

        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if ($this->topic !== 'all') {
            $query->where('topic', $this->topic);
        }

        $metrics = [
            'total' => CommunityInquiry::count(),
            'open' => CommunityInquiry::where('status', CommunityInquiry::STATUS_OPEN)->count(),
            'in_progress' => CommunityInquiry::where('status', CommunityInquiry::STATUS_IN_PROGRESS)->count(),
            'resolved' => CommunityInquiry::where('status', CommunityInquiry::STATUS_RESOLVED)->count(),
        ];

        $selectedInquiry = $this->selectedInquiryId
            ? CommunityInquiry::with(['user', 'repliedBy', 'replies.user'])->find($this->selectedInquiryId)
            : null;

        $inquiries = $query->paginate($this->perPage)
            ->withPath(route('admin.inquiries.index'))
            ->appends([
                'q' => $this->search,
                'status' => $this->status,
                'topic' => $this->topic,
                'per_page' => $this->perPage,
            ]);

        return view('livewire.admin.inquiry-manager', [
            'inquiries' => $inquiries,
            'metrics' => $metrics,
            'topics' => CommunityInquiry::TOPICS,
            'selectedInquiry' => $selectedInquiry,
        ]);
    }
}
