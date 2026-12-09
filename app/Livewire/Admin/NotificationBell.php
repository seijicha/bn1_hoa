<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AccountVerification;
use App\Models\CommunityInquiry;
use App\Models\FacilityReservation;
use App\Models\User;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Computed;
use Livewire\Component;

class NotificationBell extends Component
{
    public function markAllRead(): void
    {
        $user = Auth::user();
        if (! $user instanceof User || ! $user->exists) {
            return;
        }

        Cache::put($this->readCacheKey($user), now()->toIso8601String(), now()->addDays(30));
        unset($this->feed);
    }

    public function resolveInquiry(int $inquiryId): void
    {
        $user = Auth::user();
        if (! $user instanceof User || ! $user->isAdmin()) {
            return;
        }

        $inquiry = CommunityInquiry::find($inquiryId);
        if (! $inquiry || $inquiry->status === CommunityInquiry::STATUS_RESOLVED) {
            return;
        }

        $oldStatus = $inquiry->status;
        $inquiry->update(['status' => CommunityInquiry::STATUS_RESOLVED]);

        AuditLogger::log(
            action: 'community_inquiry.resolve',
            description: "Marked inquiry [{$inquiry->reference_code}] from {$inquiry->name} as resolved.",
            module: 'Inquiries',
            auditable: $inquiry,
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => CommunityInquiry::STATUS_RESOLVED],
        );

        unset($this->feed);
        $this->dispatch('notify', type: 'success', message: "Inquiry {$inquiry->reference_code} marked as handled.");
    }

    /**
     * @return array{
     *     items: list<array<string, mixed>>,
     *     totalCount: int,
     *     unreadCount: int,
     *     counts: array{bookings: int, verifications: int, inquiries: int}
     * }
     */
    #[Computed]
    public function feed(): array
    {
        $empty = [
            'items' => [],
            'totalCount' => 0,
            'unreadCount' => 0,
            'counts' => ['bookings' => 0, 'verifications' => 0, 'inquiries' => 0],
        ];

        $user = Auth::user();
        if (! $user instanceof User || ! $user->exists || ! $user->isAdmin()) {
            return $empty;
        }

        $lastReadRaw = Cache::get($this->readCacheKey($user));
        $lastReadAt = is_string($lastReadRaw) ? Carbon::parse($lastReadRaw) : null;

        $items = [];
        $counts = ['bookings' => 0, 'verifications' => 0, 'inquiries' => 0];

        try {
            if (($user->role === User::ROLE_ADMIN || $user->hasPermissionTo('facilities.calendar')) && Schema::hasTable('facility_reservations')) {
                $pendingBookingsQuery = FacilityReservation::query()
                    ->where('status', FacilityReservation::STATUS_PENDING);

                $counts['bookings'] = (clone $pendingBookingsQuery)->count();

                $bookings = $pendingBookingsQuery
                    ->with('facility')
                    ->latest('created_at')
                    ->limit(5)
                    ->get();

                foreach ($bookings as $booking) {
                    $timestamp = $booking->created_at ?? now();
                    $items[] = [
                        'id' => 'booking-'.$booking->id,
                        'type' => 'booking',
                        'icon' => 'calendar-clock',
                        'title' => 'New facility booking request',
                        'subtitle' => "{$booking->booked_by_name} · ".($booking->facility?->name ?? 'Facility')." ({$booking->reference_code})",
                        'meta' => $booking->reservation_date?->format('M j, Y').' · '.$booking->formatted_time_range,
                        'href' => route('admin.reservations.index'),
                        'created_at' => $timestamp,
                        'time_ago' => $timestamp->diffForHumans(),
                        'unread' => $lastReadAt === null || $timestamp->gt($lastReadAt),
                    ];
                }
            }

            if (($user->role === User::ROLE_ADMIN || $user->hasPermissionTo('residents.verifications')) && Schema::hasTable('account_verifications')) {
                $pendingVerificationsQuery = AccountVerification::query()
                    ->where('status', AccountVerification::STATUS_PENDING);

                $counts['verifications'] = (clone $pendingVerificationsQuery)->count();

                $verifications = $pendingVerificationsQuery
                    ->with('user')
                    ->latest('submitted_at')
                    ->latest('id')
                    ->limit(5)
                    ->get();

                foreach ($verifications as $verification) {
                    $timestamp = $verification->submitted_at ?? $verification->created_at ?? now();
                    $items[] = [
                        'id' => 'verification-'.$verification->id,
                        'type' => 'verification',
                        'icon' => 'shield-check',
                        'title' => 'Residency verification pending',
                        'subtitle' => ($verification->user?->name ?? 'Resident').' submitted proof of residency',
                        'meta' => ucwords(str_replace('_', ' ', (string) $verification->document_type)),
                        'href' => route('admin.verifications.index'),
                        'created_at' => $timestamp,
                        'time_ago' => $timestamp->diffForHumans(),
                        'unread' => $lastReadAt === null || $timestamp->gt($lastReadAt),
                    ];
                }
            }

            if (Schema::hasTable('community_inquiries')) {
                $openInquiriesQuery = CommunityInquiry::query()
                    ->where('status', CommunityInquiry::STATUS_OPEN);

                $counts['inquiries'] = (clone $openInquiriesQuery)->count();

                $inquiries = $openInquiriesQuery
                    ->latest('created_at')
                    ->limit(5)
                    ->get();

                foreach ($inquiries as $inquiry) {
                    $timestamp = $inquiry->created_at ?? now();
                    $items[] = [
                        'id' => 'inquiry-'.$inquiry->id,
                        'inquiry_id' => $inquiry->id,
                        'type' => 'inquiry',
                        'icon' => 'mail',
                        'title' => "Online inquiry · {$inquiry->topic}",
                        'subtitle' => "{$inquiry->name} ({$inquiry->reference_code})",
                        'meta' => str($inquiry->message)->limit(80)->toString(),
                        'href' => route('admin.inquiries.index'),
                        'created_at' => $timestamp,
                        'time_ago' => $timestamp->diffForHumans(),
                        'unread' => $lastReadAt === null || $timestamp->gt($lastReadAt),
                    ];
                }
            }
        } catch (QueryException) {
            return $empty;
        }

        usort($items, static fn (array $a, array $b): int => $b['created_at']->getTimestamp() <=> $a['created_at']->getTimestamp());
        $items = array_slice($items, 0, 10);

        $totalCount = $counts['bookings'] + $counts['verifications'] + $counts['inquiries'];
        $unreadCount = count(array_filter($items, static fn (array $item): bool => (bool) $item['unread']));

        return [
            'items' => $items,
            'totalCount' => $totalCount,
            'unreadCount' => $unreadCount,
            'counts' => $counts,
        ];
    }

    protected function readCacheKey(User $user): string
    {
        return "admin_notifications_read_at:{$user->id}";
    }

    public function render(): View
    {
        return view('livewire.admin.notification-bell');
    }
}
