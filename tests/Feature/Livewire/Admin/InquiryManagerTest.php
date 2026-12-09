<?php

use App\Livewire\Admin\InquiryManager;
use App\Mail\CommunityInquiryReplyMail;
use App\Models\CommunityInquiry;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

describe('Admin InquiryManager', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('renders the online inquiries page for admins and blocks residents', function () {
        $this->actingAs($this->admin)
            ->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee('Online Inquiries');

        $this->actingAs($this->resident)
            ->get(route('admin.inquiries.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('filters inquiries, views details, updates status, and deletes records', function () {
        $openInquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0001',
            'name' => 'Ana Villanueva',
            'email' => 'ana@gmail.com',
            'phone' => '09175551234',
            'topic' => 'Facility rental',
            'message' => 'Can we reserve the Multipurpose Hall next month?',
            'status' => CommunityInquiry::STATUS_OPEN,
        ]);

        $resolvedInquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0002',
            'name' => 'Ramon Diaz',
            'email' => 'ramon@gmail.com',
            'topic' => 'Dues & billing',
            'message' => 'Requesting monthly dues statement.',
            'status' => CommunityInquiry::STATUS_RESOLVED,
        ]);

        Livewire::actingAs($this->admin)
            ->test(InquiryManager::class)
            ->assertSee('INQ-2026-0001')
            ->assertSee('INQ-2026-0002')
            ->set('status', 'open')
            ->assertSee('INQ-2026-0001')
            ->assertDontSee('INQ-2026-0002')
            ->call('resetFilters')
            ->set('search', 'Ramon')
            ->assertSee('INQ-2026-0002')
            ->assertDontSee('INQ-2026-0001')
            ->call('resetFilters')
            ->call('viewInquiry', $openInquiry->id)
            ->assertSee('Can we reserve the Multipurpose Hall next month?')
            ->call('updateStatus', $openInquiry->id, CommunityInquiry::STATUS_IN_PROGRESS)
            ->call('updateStatus', $openInquiry->id, CommunityInquiry::STATUS_RESOLVED)
            ->call('deleteInquiry', $resolvedInquiry->id);

        expect($openInquiry->fresh()->status)->toBe(CommunityInquiry::STATUS_RESOLVED)
            ->and(CommunityInquiry::find($resolvedInquiry->id))->toBeNull();
    });

    it('sends an admin reply directly from the dashboard, saves it, and emails the sender', function () {
        Mail::fake();

        $inquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0009',
            'name' => 'Czarina Delfin',
            'email' => 'czarinad91@gmail.com',
            'phone' => '09297831392',
            'topic' => 'General inquiry',
            'message' => 'Hello HOA office, what are your Saturday hours?',
            'status' => CommunityInquiry::STATUS_OPEN,
        ]);

        Livewire::actingAs($this->admin)
            ->test(InquiryManager::class)
            ->call('viewInquiry', $inquiry->id)
            ->set('replyMessage', 'Hi Czarina! Our HOA office is open Saturdays from 8:00 AM to 12:00 NN.')
            ->set('markResolvedOnReply', true)
            ->call('sendReply')
            ->assertHasNoErrors();

        $fresh = $inquiry->fresh();
        expect($fresh->admin_reply)->toBe('Hi Czarina! Our HOA office is open Saturdays from 8:00 AM to 12:00 NN.')
            ->and($fresh->replied_by)->toBe($this->admin->id)
            ->and($fresh->replied_at)->not->toBeNull()
            ->and($fresh->status)->toBe(CommunityInquiry::STATUS_RESOLVED);

        Mail::assertSent(CommunityInquiryReplyMail::class, function (CommunityInquiryReplyMail $mail) use ($inquiry) {
            return $mail->hasTo('czarinad91@gmail.com')
                && $mail->inquiry->id === $inquiry->id;
        });

        $rendered = (new CommunityInquiryReplyMail(
            inquiry: $fresh,
            replyMessage: $fresh->admin_reply,
            responderName: $this->admin->name,
        ))->render();

        expect($rendered)
            ->toContain('Response to Your Inquiry')
            ->toContain('INQ-2026-0009')
            ->toContain('Our HOA office is open Saturdays from 8:00 AM to 12:00 NN.');
    });

    it('defaults to 15 records per page and normalizes reactive pagination page sizes', function () {
        Livewire::actingAs($this->admin)
            ->test(InquiryManager::class)
            ->assertSet('perPage', 15)
            ->assertSeeHtml('name="pagination_per_page"')
            ->assertSeeHtml('wire:model.live="perPage"')
            ->set('perPage', 25)
            ->assertSet('perPage', 25)
            ->set('perPage', 999)
            ->assertSet('perPage', 15);
    });
});
