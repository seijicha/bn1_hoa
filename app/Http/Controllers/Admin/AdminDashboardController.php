<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the HOA executive administrator dashboard.
     */
    public function index(): View
    {
        /** @var User $admin */
        $admin = Auth::user();

        return view('admin.dashboard', [
            'admin' => $admin,
            'metrics' => $this->getMetricsData(),
            'gateEntries' => $this->getGateEntriesData(),
            'paymentSubmissions' => $this->getPaymentSubmissionsData(),
            'pendingApprovals' => $this->getPendingApprovalsData(),
            'unreadInquiries' => $this->getUnreadInquiriesData(),
        ]);
    }

    /**
     * Retrieve executive dashboard metrics and KPI card figures.
     *
     * @return array<string, mixed>
     */
    private function getMetricsData(): array
    {
        return [
            'total_households' => [
                'value' => 1248,
                'formatted' => '1,248',
                'active_count' => 1225,
                'occupancy_rate' => 98.2,
                'clusters_count' => 15,
                'subtext' => 'Clusters A to O (15 Clusters)',
                'trend' => '98.2% Occupancy Rate',
                'trend_type' => 'positive',
            ],
            'active_residents' => [
                'value' => 3892,
                'formatted' => '3,892',
                'verified_profiles' => 3740,
                'new_this_month' => 24,
                'subtext' => 'Registered & verified members',
                'trend' => '+24 this month',
                'trend_type' => 'positive',
            ],
            'dues_collected' => [
                'collected' => 624500,
                'target' => 750000,
                'formatted_collected' => '₱624,500',
                'formatted_target' => '₱750,000',
                'percentage' => 83.3,
                'remaining' => 125500,
                'formatted_remaining' => '₱125,500',
                'period' => 'October 2026 Assessment',
                'subtext' => '83.3% of monthly target met',
                'trend' => '83.3% Target Met',
                'trend_type' => 'positive',
            ],
            'today_visitors' => [
                'value' => 42,
                'formatted' => '42',
                'checked_in' => 28,
                'expected' => 14,
                'exited' => 31,
                'subtext' => '28 Checked-in • 14 Expected',
                'trend' => 'Gate 1 & Gate 2 Active',
                'trend_type' => 'positive',
            ],
            'pending_bookings' => [
                'value' => 8,
                'formatted' => '8',
                'awaiting_payment' => 5,
                'schedule_review' => 3,
                'subtext' => '5 Awaiting payment • 3 Review',
                'trend' => 'Needs Verification',
                'trend_type' => 'warning',
            ],
            'unread_inquiries' => [
                'value' => 5,
                'formatted' => '5',
                'high_priority' => 2,
                'general' => 3,
                'subtext' => '2 High priority • 3 General',
                'trend' => 'Portal Helpdesk',
                'trend_type' => 'warning',
            ],
        ];
    }

    /**
     * Retrieve recent gate entries and security logs.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getGateEntriesData(): array
    {
        return [
            [
                'id' => 'GE-9082',
                'visitor_name' => 'Mark Anthony Reyes',
                'pass_type' => 'Visitor',
                'host_resident' => 'Roberto Tan',
                'cluster_lot' => 'Cluster C, Lot 14',
                'gate' => 'Gate 1 (Main Gate)',
                'vehicle_type' => 'Private Car',
                'plate_number' => 'NDX-4821',
                'access_code' => 'GP-84920',
                'purpose' => 'Personal Visit / Family Dinner',
                'status' => 'checked_in',
                'status_label' => 'Checked In',
                'timestamp' => '10:42 AM',
                'time_ago' => '8 mins ago',
            ],
            [
                'id' => 'GE-9081',
                'visitor_name' => 'Lalamove Delivery (J. Bautista)',
                'pass_type' => 'Delivery',
                'host_resident' => 'Maria Santos',
                'cluster_lot' => 'Cluster G, Lot 08',
                'gate' => 'Gate 2 (North Gate)',
                'vehicle_type' => 'Motorcycle',
                'plate_number' => '892-NBC',
                'access_code' => 'DL-39104',
                'purpose' => 'Parcel Delivery',
                'status' => 'in_transit',
                'status_label' => 'In Transit',
                'timestamp' => '10:35 AM',
                'time_ago' => '15 mins ago',
            ],
            [
                'id' => 'GE-9080',
                'visitor_name' => 'Engr. Arnold Cruz',
                'pass_type' => 'Contractor',
                'host_resident' => 'HOA Maintenance Desk',
                'cluster_lot' => 'Cluster K Substation',
                'gate' => 'Gate 1 (Main Gate)',
                'vehicle_type' => 'Utility Van',
                'plate_number' => 'NCD-1092',
                'access_code' => 'CT-44019',
                'purpose' => 'Meralco Streetlight Inspection',
                'status' => 'checked_in',
                'status_label' => 'Checked In',
                'timestamp' => '10:15 AM',
                'time_ago' => '35 mins ago',
            ],
            [
                'id' => 'GE-9079',
                'visitor_name' => 'Clarissa Gomez',
                'pass_type' => 'Visitor',
                'host_resident' => 'Elena Gomez',
                'cluster_lot' => 'Cluster A, Lot 22',
                'gate' => 'Gate 1 (Main Gate)',
                'vehicle_type' => 'Walk-in / Drop-off',
                'plate_number' => 'N/A',
                'access_code' => 'GP-94812',
                'purpose' => 'Relative Visit',
                'status' => 'exited',
                'status_label' => 'Exited Gate',
                'timestamp' => '09:50 AM',
                'time_ago' => '1 hr ago',
            ],
            [
                'id' => 'GE-9078',
                'visitor_name' => 'GrabFood Express (R. Dizon)',
                'pass_type' => 'Delivery',
                'host_resident' => 'David Lim',
                'cluster_lot' => 'Cluster B, Lot 05',
                'gate' => 'Gate 1 (Main Gate)',
                'vehicle_type' => 'Motorcycle',
                'plate_number' => '441-ABC',
                'access_code' => 'DL-28941',
                'purpose' => 'Food Delivery Order',
                'status' => 'exited',
                'status_label' => 'Exited Gate',
                'timestamp' => '09:30 AM',
                'time_ago' => '1.2 hrs ago',
            ],
        ];
    }

    /**
     * Retrieve newest payment submissions and billing receipts.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getPaymentSubmissionsData(): array
    {
        return [
            [
                'id' => 'PAY-2026-1049',
                'resident_name' => 'Eduardo Ramos',
                'cluster_lot' => 'Cluster C, Lot 12',
                'payment_type' => 'Monthly HOA Dues',
                'period' => 'October 2026 Assessment',
                'amount' => 1500.00,
                'formatted_amount' => '₱1,500.00',
                'method' => 'GCash',
                'reference_number' => '9002-1849-2091',
                'has_receipt' => true,
                'receipt_filename' => 'gcash_receipt_oct_c12.jpg',
                'status' => 'pending',
                'status_label' => 'Pending Verification',
                'submitted_at' => '10:45 AM',
                'time_ago' => '5 mins ago',
            ],
            [
                'id' => 'PAY-2026-1048',
                'resident_name' => 'Patricia Valdez',
                'cluster_lot' => 'Cluster A, Lot 08',
                'payment_type' => 'Clubhouse Rental Deposit',
                'period' => 'Event Reservation Deposit',
                'amount' => 5000.00,
                'formatted_amount' => '₱5,000.00',
                'method' => 'BDO Online Transfer',
                'reference_number' => 'BDO-8849201948',
                'has_receipt' => true,
                'receipt_filename' => 'bdo_transfer_valdez_ch.pdf',
                'status' => 'pending',
                'status_label' => 'Pending Verification',
                'submitted_at' => '10:32 AM',
                'time_ago' => '18 mins ago',
            ],
            [
                'id' => 'PAY-2026-1047',
                'resident_name' => 'Manuel Ocampo',
                'cluster_lot' => 'Cluster F, Lot 21',
                'payment_type' => 'RFID Sticker (2 Vehicles)',
                'period' => 'Vehicle Decal Issuance',
                'amount' => 800.00,
                'formatted_amount' => '₱800.00',
                'method' => 'Maya',
                'reference_number' => 'MAY-491028491',
                'has_receipt' => true,
                'receipt_filename' => 'maya_rfid_ocampo.jpg',
                'status' => 'verified',
                'status_label' => 'Verified by Staff',
                'submitted_at' => '10:05 AM',
                'time_ago' => '45 mins ago',
            ],
            [
                'id' => 'PAY-2026-1046',
                'resident_name' => 'Teresa Villanueva',
                'cluster_lot' => 'Cluster D, Lot 04',
                'payment_type' => 'Monthly HOA Dues (Q4 Advance)',
                'period' => 'Oct – Dec 2026 Dues',
                'amount' => 4500.00,
                'formatted_amount' => '₱4,500.00',
                'method' => 'BPI Bank Transfer',
                'reference_number' => 'BPI-994102941',
                'has_receipt' => true,
                'receipt_filename' => 'bpi_q4_dues_d04.pdf',
                'status' => 'verified',
                'status_label' => 'Verified by Staff',
                'submitted_at' => '09:40 AM',
                'time_ago' => '1.1 hrs ago',
            ],
            [
                'id' => 'PAY-2026-1045',
                'resident_name' => 'Fernando Cruz',
                'cluster_lot' => 'Cluster H, Lot 15',
                'payment_type' => 'Covered Court Night Lights Fee',
                'period' => 'Facility Utility Charge',
                'amount' => 600.00,
                'formatted_amount' => '₱600.00',
                'method' => 'GCash',
                'reference_number' => '9002-7718-9921',
                'has_receipt' => true,
                'receipt_filename' => 'gcash_court_cruz.jpg',
                'status' => 'pending',
                'status_label' => 'Pending Verification',
                'submitted_at' => '08:50 AM',
                'time_ago' => '2 hrs ago',
            ],
        ];
    }

    /**
     * Retrieve pending approvals across facilities, permits, and registrations.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getPendingApprovalsData(): array
    {
        return [
            [
                'id' => 'APP-2026-081',
                'type' => 'facility_booking',
                'type_label' => 'Facility Booking',
                'title' => 'Clubhouse Main Function Hall',
                'applicant_name' => 'Corazon Alcantara',
                'cluster_lot' => 'Cluster E, Lot 09',
                'schedule' => 'Oct 18, 2026 • 1:00 PM – 7:00 PM (6 hrs)',
                'purpose' => '50th Birthday Celebration (Est. 80 guests)',
                'fee_amount' => '₱4,500.00',
                'deposit_amount' => '₱2,000.00',
                'payment_status' => 'Deposit Attached (₱2,000)',
                'priority' => 'high',
                'submitted_at' => 'Today, 09:15 AM',
                'time_ago' => '1.5 hrs ago',
            ],
            [
                'id' => 'APP-2026-080',
                'type' => 'vehicle_rfid',
                'type_label' => 'Vehicle Sticker / RFID',
                'title' => '2024 Toyota Fortuner (Black)',
                'applicant_name' => 'Jonathan Mercado',
                'cluster_lot' => 'Cluster B, Lot 17',
                'schedule' => 'Plate: NAA-8821 • RFID Tag: Tag #BN1-2641',
                'purpose' => 'Primary Household Vehicle RFID Registration',
                'fee_amount' => '₱400.00',
                'deposit_amount' => 'N/A',
                'payment_status' => 'Paid via GCash',
                'priority' => 'medium',
                'submitted_at' => 'Today, 08:30 AM',
                'time_ago' => '2.2 hrs ago',
            ],
            [
                'id' => 'APP-2026-079',
                'type' => 'tenant_clearance',
                'type_label' => 'Tenant Move-In Clearance',
                'title' => 'Tenant Move-in Authorization',
                'applicant_name' => 'Atty. Gabriel Perez (Owner)',
                'cluster_lot' => 'Cluster J, Lot 03',
                'schedule' => 'Target Move-in: Oct 15, 2026',
                'purpose' => 'Tenant: Carlos Morales • Complete ID & Lease Docs',
                'fee_amount' => '₱500.00',
                'deposit_amount' => 'N/A',
                'payment_status' => 'Paid at HOA Office',
                'priority' => 'medium',
                'submitted_at' => 'Yesterday, 4:20 PM',
                'time_ago' => '18 hrs ago',
            ],
            [
                'id' => 'APP-2026-078',
                'type' => 'facility_booking',
                'type_label' => 'Facility Booking',
                'title' => 'Covered Basketball Court',
                'applicant_name' => 'BN1 Youth Council (Rep: Ken Diaz)',
                'cluster_lot' => 'Cluster A, Lot 04',
                'schedule' => 'Oct 25, 2026 • 8:00 AM – 5:00 PM',
                'purpose' => 'Annual Inter-Cluster Youth Sportsfest Tournament',
                'fee_amount' => '₱2,800.00',
                'deposit_amount' => '₱1,000.00',
                'payment_status' => 'Pending Verification',
                'priority' => 'high',
                'submitted_at' => 'Yesterday, 2:10 PM',
                'time_ago' => '20 hrs ago',
            ],
        ];
    }

    /**
     * Retrieve unread inbound inquiries from the public portal contact desk.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getUnreadInquiriesData(): array
    {
        return [
            [
                'id' => 'INQ-402',
                'sender_name' => 'Dra. Vivian Mendoza',
                'sender_email' => 'dr.mendoza@gmail.com',
                'subject' => 'Clearance Request for Solar Roof Panel Installation',
                'preview' => 'Good day HOA Admin, I would like to inquire about the engineering requirements and clearance fee for installing solar rooftop panels on our property in Cluster D...',
                'category' => 'Home Construction / Renovation',
                'priority' => 'high',
                'time_ago' => '25 mins ago',
            ],
            [
                'id' => 'INQ-401',
                'sender_name' => 'Leo Gutierrez',
                'sender_email' => 'leogutierrez@yahoo.com',
                'subject' => 'Clubhouse Booking Availability for November Alumni Gathering',
                'preview' => 'Inquiring if the Main Function Hall is still vacant for November 28, 2026 evening. Please send the catering guidelines and sound system rental rates...',
                'category' => 'Amenities & Rentals',
                'priority' => 'normal',
                'time_ago' => '2 hrs ago',
            ],
            [
                'id' => 'INQ-400',
                'sender_name' => 'Barangay Health Center',
                'sender_email' => 'health.bagongnayon1@antipolo.gov.ph',
                'subject' => 'Free Anti-Rabies Pet Vaccination Drive Schedule Coordination',
                'preview' => 'Coordinating with the HOA Board for the upcoming free pet vaccination and microchipping caravan scheduled at the Covered Court this coming November...',
                'category' => 'Community Service',
                'priority' => 'high',
                'time_ago' => '4 hrs ago',
            ],
        ];
    }
}
