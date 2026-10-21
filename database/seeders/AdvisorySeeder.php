<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Advisory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdvisorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first() ?? User::first();
        $authorId = $admin?->id;

        $advisories = [
            [
                'reference_code' => 'adv-2026-041',
                'title' => 'Scheduled Water Service Interruption — Phases 3 and 4',
                'category' => Advisory::CATEGORY_EMERGENCY,
                'is_pinned' => true,
                'is_urgent' => true,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-09-11 08:30:00'),
                'issuing_office' => 'HOA Utilities Committee / Manila Water Coordination Desk',
                'affected_areas' => 'Phase 3 (Blocks 12–19) and Phase 4 (Blocks 20–27)',
                'schedule_details' => 'September 15, 2026, 10:00 PM – September 16, 2026, 5:00 AM',
                'summary' => 'Water service will be temporarily shut off for emergency repair of the main distribution line along Sampaguita Street.',
                'content' => "<p class='font-semibold text-slate-800 mb-2'>Water service will be temporarily shut off for emergency repair of the main distribution line along Sampaguita Street.</p><p class='mb-2'>An emergency repair of a ruptured 150mm distribution line will require a full shutdown of water service in the affected phases.</p><p class='mb-2'>Residents are advised to store enough water for drinking and household use before the shutdown begins.</p><p class='mb-2'>Two water tankers will be stationed at the Covered Court and the Phase 4 Basketball Court for the duration of the interruption.</p><p class='mb-0'>Normal pressure may take up to three hours to stabilize after service is restored. Discolored water should be flushed before use.</p>",
            ],
            [
                'reference_code' => 'adv-2026-040',
                'title' => 'Enhanced Community Night Patrols and Perimeter Security',
                'category' => Advisory::CATEGORY_SECURITY,
                'is_pinned' => true,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-09-08 14:00:00'),
                'issuing_office' => 'HOA Security Committee',
                'affected_areas' => 'Phases 1, 2, 3 & 4 Perimeter Roads',
                'schedule_details' => 'Nightly, 10:00 PM – 5:00 AM',
                'summary' => 'The HOA Security Committee has deployed coordinated roving patrols and updated perimeter lighting for nighttime community safety.',
                'content' => "<p class='font-semibold text-slate-800 mb-2'>Beginning September 2026, the HOA Security Committee has instituted coordinated roving nighttime patrols across all sectors.</p><p class='mb-2'>Security personnel will conduct hourly roving checks along major thoroughfares, parks, and outer perimeters from 10:00 PM to 5:00 AM.</p><p class='mb-2'>Residents are requested to ensure street-facing exterior lights are operational and to report any unusual activity to the 24/7 security guardhouse hotline.</p><p class='mb-0'>For security inquiries or emergencies, please contact the Guardhouse Dispatch at (02) 8696-1234 or email security@bagongnayon1hoa.org.</p>",
            ],
            [
                'reference_code' => 'adv-2026-039',
                'title' => 'Annual General Homeowners Meeting and Assembly 2026',
                'category' => Advisory::CATEGORY_EVENTS,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-09-01 09:00:00'),
                'issuing_office' => 'HOA Election Committee (ELECOM)',
                'affected_areas' => 'All Registered Homeowners',
                'schedule_details' => 'Sunday, October 25, 2026, 9:00 AM – 3:00 PM',
                'summary' => 'Pursuant to the HOA By-Laws, the Annual General Homeowners Meeting will convene at the BN1 Covered Court. Quorum of 50% + 1 required.',
                'content' => "<p class='font-semibold text-slate-800 mb-2'>Pursuant to Article V of the BN1 HOA By-Laws, the 2026 Annual General Assembly will convene at the BN1 Covered Court on Sunday, October 25, 2026.</p><p class='mb-2'>Agenda includes: President's Annual Report, Treasurer's Audited Financial Statement, Proposed 2027 Budget, and the Election of five (5) new members of the Board of Directors.</p><p class='mb-2'>Quorum requirement is 50% + 1 of active members in good standing. Proxy forms must be submitted to the Secretariat not later than October 20, 2026.</p><p class='mb-0'>Free lunch and registration kits will be provided to all registered attendees.</p>",
            ],
            [
                'reference_code' => 'adv-2026-038',
                'title' => 'Road Resurfacing and Drainage Clearing on Narra Avenue',
                'category' => Advisory::CATEGORY_MAINTENANCE,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-08-27 11:15:00'),
                'issuing_office' => 'HOA Infrastructure & Maintenance Committee',
                'affected_areas' => 'Narra Avenue (Between Blocks 4 and 9)',
                'schedule_details' => 'September 20 – 24, 2026, 8:00 AM – 5:00 PM daily',
                'summary' => 'One-lane traffic will be in effect on Narra Avenue during asphalt overlay and drainage desilting works. Please follow posted detours.',
                'content' => "<p class='font-semibold text-slate-800 mb-2'>Road resurfacing and drainage clearing works will commence on Narra Avenue beginning September 20, 2026.</p><p class='mb-2'>One-lane alternating traffic will be implemented. Security guards and marshals will direct traffic at both ends of the construction zone.</p><p class='mb-2'>Street parking along Narra Avenue will be strictly prohibited for the duration of the project. Vehicles parked in the work zone will be towed to the designated holding area.</p><p class='mb-0'>Residents of Blocks 4 through 9 are advised to use the Acacia Street detour during peak morning and afternoon hours.</p>",
            ],
            [
                'reference_code' => 'adv-2026-037',
                'title' => 'Revised Solid Waste Segregation Guidelines and Pickup Schedule',
                'category' => Advisory::CATEGORY_GENERAL,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-08-20 10:00:00'),
                'issuing_office' => 'HOA Environment Committee / Barangay Solid Waste Desk',
                'affected_areas' => 'All Phases and Blocks',
                'schedule_details' => 'Effective September 1, 2026 (Biodegradable: MWF | Non-bio: TThS)',
                'summary' => "The HOA in coordination with the Barangay is enforcing the strict 'No Segregation, No Collection' policy. Fines apply for non-compliance.",
                'content' => "<p class='font-semibold text-slate-800 mb-2'>In accordance with RA 9003 and Barangay Ordinance 2024-03, strict waste segregation at source is mandatory for all households.</p><p class='mb-2'>Biodegradable (wet) waste collection: Monday, Wednesday, Friday starting at 6:00 AM.</p><p class='mb-2'>Non-biodegradable / Residual waste collection: Tuesday, Thursday, Saturday starting at 6:00 AM.</p><p class='mb-2'>Recyclable materials and hazardous/electronic waste: Every second Saturday of the month at the Barangay MRF drop-off point.</p><p class='mb-0'>A penalty of ₱500 per violation will be charged to the homeowner's account after one warning.</p>",
            ],
            [
                'reference_code' => 'adv-2026-036',
                'title' => 'Covered Court and Sports Complex Booking Policy for Q4 2026',
                'category' => Advisory::CATEGORY_EVENTS,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-08-15 13:45:00'),
                'issuing_office' => 'HOA Sports & Recreation Committee',
                'affected_areas' => 'Covered Court, Tennis Court, and Sports Lounge',
                'schedule_details' => 'Bookings open September 1, 2026 for October – December slots',
                'summary' => 'Online reservation for the BN1 Covered Court and sports amenities for Q4 opens on September 1. Advance payment is required.',
                'content' => "<p class='font-semibold text-slate-800 mb-2'>The Sports & Recreation Committee announces the opening of facility reservations for the fourth quarter of 2026.</p><p class='mb-2'>All reservations must be made through this online portal at least seven (7) days prior to the requested date.</p><p class='mb-2'>A 50% down payment is required within 48 hours of reservation confirmation to secure the slot.</p><p class='mb-0'>For community league and tournament applications, contact sports@bagongnayon1hoa.org.</p>",
            ],
            [
                'reference_code' => 'adv-2026-035',
                'title' => 'Free Anti-Rabies Vaccination and Pet Registration Caravan',
                'category' => Advisory::CATEGORY_GENERAL,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-08-10 09:30:00'),
                'issuing_office' => 'HOA Health & Community Welfare Committee / City Vet',
                'affected_areas' => 'Phase 1 Multi-Purpose Hall Grounds',
                'schedule_details' => 'Saturday, September 26, 2026, 8:00 AM – 2:00 PM',
                'summary' => "Free anti-rabies shots for dogs and cats in partnership with the City Veterinary Office. Bring your pet's health card if available.",
                'content' => "<p class='font-semibold text-slate-800 mb-2'>The BN1 HOA Health Committee, in partnership with the City Veterinary Services Office, will hold a free pet vaccination caravan.</p><p class='mb-2'>Services offered: Free anti-rabies vaccination, free deworming for puppies/kittens, microchipping at a subsidized rate, and HOA Pet ID registration.</p><p class='mb-2'>Pets must be at least three (3) months old, healthy, and on leash or in carriers.</p><p class='mb-0'>One pet per handler recommended. First come, first served; 200 vaccine doses available.</p>",
            ],
            [
                'reference_code' => 'adv-2026-034',
                'title' => 'CCTV Network Upgrade and Fiber Backbone Installation Completed',
                'category' => Advisory::CATEGORY_SECURITY,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_PUBLISHED,
                'published_at' => Carbon::parse('2026-08-03 16:20:00'),
                'issuing_office' => 'HOA Security & IT Committees',
                'affected_areas' => 'Main Perimeter, Gate 1, Gate 2, and All Intersections',
                'schedule_details' => 'Completed August 1, 2026 (Operational)',
                'summary' => 'The high-definition CCTV security network covering 32 village intersections and all entry gates is now fully operational.',
                'content' => "<p class='font-semibold text-slate-800 mb-2'>The Board is pleased to announce the completion of the Phase 2 Village Security Infrastructure Project.</p><p class='mb-2'>Thirty-two (32) new high-definition IP cameras equipped with night-vision and automatic license plate recognition (ALPR) have been installed.</p><p class='mb-2'>All cameras are monitored 24/7 from the central Security Operations Command Center at the Main Gate Guardhouse.</p><p class='mb-0'>Incident footage requests may be filed at the Security Office by authorized homeowners within 14 days of an occurrence.</p>",
            ],
            [
                'reference_code' => 'adv-2026-042',
                'title' => 'Proposed Solar Streetlighting Installation for Phase 2 Walkways',
                'category' => Advisory::CATEGORY_MAINTENANCE,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_DRAFT,
                'published_at' => null,
                'issuing_office' => 'HOA Infrastructure & Maintenance Committee',
                'affected_areas' => 'Phase 2 Linear Park and Walkways',
                'schedule_details' => 'Target Implementation: Q1 2027',
                'summary' => 'Draft project proposal for the conversion of 40 perimeter halogen lamps to solar-powered LED fixtures with motion sensors.',
                'content' => '<p class="font-semibold text-slate-800 mb-2">Notice of upcoming community bidding and stakeholder review for the Phase 2 Solar Streetlight Initiative.</p><p class="mb-2">The HOA intends to replace obsolete grid-tied lighting with self-sufficient solar fixtures to lower common utility dues.</p><p class="mb-0">Consultation meetings with Block Leaders will be scheduled prior to final board approval.</p>',
            ],
            [
                'reference_code' => 'adv-2026-030',
                'title' => 'Typhoon Enteng Preparedness and Emergency Response Protocol',
                'category' => Advisory::CATEGORY_EMERGENCY,
                'is_pinned' => false,
                'is_urgent' => false,
                'status' => Advisory::STATUS_ARCHIVED,
                'published_at' => Carbon::parse('2026-07-22 06:00:00'),
                'issuing_office' => 'HOA Disaster Risk Reduction Committee (DRRMO)',
                'affected_areas' => 'All Phases, Low-lying Creek Perimeters',
                'schedule_details' => 'Deactivated: July 25, 2026',
                'summary' => 'Preemptive typhoon preparedness advisory, sandbag distribution, and emergency evacuation center notice.',
                'content' => '<p class="font-semibold text-slate-800 mb-2">Emergency protocol notice for Typhoon Enteng warning levels.</p><p class="mb-2">Sandbagging operations were carried out along the creek borders. The BN1 Multi-Purpose Hall served as the designated temporary shelter.</p><p class="mb-0">All danger warnings have subsided and protocols have returned to normal standby status.</p>',
            ],
        ];

        foreach ($advisories as $item) {
            Advisory::updateOrCreate(
                ['reference_code' => $item['reference_code']],
                array_merge($item, [
                    'slug' => Str::slug($item['title']),
                    'author_id' => $authorId,
                ])
            );
        }
    }
}
