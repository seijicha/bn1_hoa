<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('AdminDashboardController', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'name' => 'System Administrator',
            'username' => 'admin',
            'email' => 'admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Secretariat Staff',
            'username' => 'staff',
            'email' => 'staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'username' => 'resident',
            'email' => 'resident@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest visitors to admin login', function () {
        $response = get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks resident users from accessing the admin dashboard', function () {
        $response = actingAs($this->resident)->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('renders the admin dashboard for authenticated admins with all 6 KPI cards', function () {
        $response = actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('System Administrator')
            ->assertSee("Here's what's happening in your community today.", false)
            // 1. Total Households
            ->assertSee('Total Households')
            ->assertSee('1,248')
            ->assertSee('Clusters A to O (15 Clusters)')
            // 2. Active Residents
            ->assertSee('Active Residents')
            ->assertSee('3,892')
            ->assertSee('Registered &amp; verified members', false)
            // 3. Monthly Dues Collected vs. Target
            ->assertSee('Dues Collected')
            ->assertSee('₱624,500')
            ->assertSee('83.3%')
            ->assertSee('Target: ₱750,000')
            // 4. Today's Visitor Entries
            ->assertSee("Today's Visitors", false)
            ->assertSee('42')
            ->assertSee('28 Checked-in • 14 Expected')
            // 5. Pending Facility Bookings
            ->assertSee('Pending Bookings')
            ->assertSee('8')
            ->assertSee('5 Awaiting payment • 3 Review')
            // 6. Unread Inquiries
            ->assertSee('Unread Messages')
            ->assertSee('5')
            ->assertSee('2 High priority • 3 General');
    });

    it('allows staff members to access the dashboard and view metrics', function () {
        $response = actingAs($this->staff)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('Secretariat Staff')
            ->assertSee('Staff Member');
    });

    it('renders the 3 live operational feeds with real-time stream data', function () {
        $response = actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            // Feed 1: Recent Gate Entries
            ->assertSee('Gate Entries')
            ->assertSee('Mark Anthony Reyes')
            ->assertSee('NDX-4821')
            ->assertSee('Checked In')
            ->assertSee('Lalamove Delivery (J. Bautista)')
            ->assertSee('892-NBC')
            ->assertSee('In Transit')

            // Feed 2: Newest Payment Submissions
            ->assertSee('Payment Submissions')
            ->assertSee('Eduardo Ramos')
            ->assertSee('₱1,500.00')
            ->assertSee('9002-1849-2091')
            ->assertSee('Patricia Valdez')
            ->assertSee('₱5,000.00')
            ->assertSee('BDO-8849201948')

            // Feed 3: Pending Approvals
            ->assertSee('Pending Approvals')
            ->assertSee('Clubhouse Main Function Hall')
            ->assertSee('Corazon Alcantara')
            ->assertSee('Oct 18, 2026 • 1:00 PM – 7:00 PM (6 hrs)')
            ->assertSee('₱4,500.00')
            ->assertSee('2024 Toyota Fortuner (Black)')
            ->assertSee('Jonathan Mercado')
            ->assertSee('Tenant Move-in Authorization');
    });

    it('renders the unread messages preview cards', function () {
        $response = actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Unread Messages')
            ->assertSee('Dra. Vivian Mendoza')
            ->assertSee('Clearance Request for Solar Roof Panel Installation')
            ->assertSee('Leo Gutierrez')
            ->assertSee('Clubhouse Booking Availability for November Alumni Gathering');
    });

    it('renders the interactive modals for payment verification and approval review', function () {
        $response = actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('paymentVerificationModal')
            ->assertSee('Verify Payment')
            ->assertSee('approvalDecisionModal')
            ->assertSee('Review Request')
            ->assertSee('Send SMS notification to applicant');
    });
});
