<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BoardResolution;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BoardResolutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first() ?? User::first();
        $authorId = $admin?->id;

        $resolutions = [
            [
                'resolution_number' => 'BR-2026-001',
                'title' => 'Approval and Adoption of the FY 2026 Annual Operating Budget and Capital Improvement Program',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_FINANCE,
                'status' => BoardResolution::STATUS_APPROVED,
                'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => 'Unanimous (7-0)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary), Vicente G. Cruz (Treasurer)',
                'adopted_at' => Carbon::parse('2026-01-10'),
                'effective_date' => Carbon::parse('2026-01-15'),
                'summary' => 'Formally approving the fiscal year 2026 operational expenditure budget of ₱4,850,000 and allocating ₱1,200,000 to the Village Capital Improvement and Reserve Fund.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> the Board of Directors of Barangay Bagong Nayon 1 Homeowners Association is empowered under Republic Act No. 9904 and the Association By-Laws to formulate, manage, and appropriate funds for community operations, security, sanitation, and infrastructure upkeep;</p>
<p class='mb-3'><strong>WHEREAS,</strong> the Finance and Audit Committee conducted comprehensive budget hearings evaluating projected dues collection, facility rental revenue, and operational expenses for calendar year 2026;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> as it is hereby resolved by the Board of Directors in regular session assembled, that the BN1 HOA FY 2026 Annual Operating Budget amounting to Four Million Eight Hundred Fifty Thousand Pesos (₱4,850,000.00) is hereby APPROVED and ADOPTED in its entirety;</p>
<p class='mb-0'><strong>BE IT FURTHER RESOLVED,</strong> that One Million Two Hundred Thousand Pesos (₱1,200,000.00) be earmarked specifically for the Village Capital Improvement & Drainage Rehabilitation Reserve Fund.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-002',
                'title' => 'Enactment of Comprehensive Solid Waste Segregation, Anti-Littering Guidelines, and Penalties',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_POLICY,
                'status' => BoardResolution::STATUS_APPROVED,
                'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => 'Unanimous (7-0)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary), Dr. Marites V. Reyes (Director)',
                'adopted_at' => Carbon::parse('2026-02-08'),
                'effective_date' => Carbon::parse('2026-03-01'),
                'summary' => 'Enacting mandatory household waste segregation (Biodegradable, Recyclable, Residual), designated collection schedules, and administrative fines for illegal dumping along community streets.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> Republic Act No. 9003 (Ecological Solid Waste Management Act of 2000) mandates local communities to institute source segregation and systematic ecological waste disposal;</p>
<p class='mb-3'><strong>WHEREAS,</strong> improper garbage disposal along Narra Avenue, Molave Street, and perimeter fences has created environmental and sanitary hazards detrimental to community health;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that all homeowners, tenants, and commercial occupants are strictly required to separate waste at source into Biodegradable, Recyclable, and Residual bins;</p>
<p class='mb-0'><strong>RESOLVED FURTHER,</strong> that violations shall incur graduated administrative penalties: First Offense - Official Written Warning; Second Offense - ₱500.00 fine; Third and succeeding offenses - ₱1,500.00 fine and referral to the Barangay Lupon.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-003',
                'title' => 'Authorization for Narra Avenue Asphalt Resurfacing and Stormwater Drainage Clearing Project',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_INFRASTRUCTURE,
                'status' => BoardResolution::STATUS_APPROVED,
                'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => 'Majority (6-1)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Vicente G. Cruz (Treasurer), Roberto T. Garcia (Director)',
                'adopted_at' => Carbon::parse('2026-03-14'),
                'effective_date' => Carbon::parse('2026-04-01'),
                'summary' => 'Authorizing competitive bidding and engagement of a licensed civil works contractor for asphalt overlay along Narra Avenue and deep desiltation of major drainage culverts.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> Narra Avenue serves as the primary ingress and egress arterial spine of Bagong Nayon 1, accommodating over 1,200 vehicle trips daily;</p>
<p class='mb-3'><strong>WHEREAS,</strong> heavy monsoon rains have eroded road subgrades, causing potholes and localized ponding between Blocks 14 and 19;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that the HOA President and Infrastructure Committee Head are authorized to solicit qualified bids, execute contractor agreements, and disburse up to ₱850,000.00 from the Reserve Fund for road resurfacing and culvert desilting;</p>
<p class='mb-0'><strong>RESOLVED FINALLY,</strong> that regular progress updates and disbursement vouchers be submitted to the Board bi-weekly during construction.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-004',
                'title' => 'Deployment of Village RFID Gate Automation System and Expansion of Perimeter High-Definition CCTV Network',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_POLICY,
                'status' => BoardResolution::STATUS_APPROVED,
                'meeting_type' => BoardResolution::MEETING_SPECIAL_BOARD,
                'voting_result' => 'Unanimous (7-0)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary), Major Rolando D. Perez (Security Head)',
                'adopted_at' => Carbon::parse('2026-04-20'),
                'effective_date' => Carbon::parse('2026-05-01'),
                'summary' => 'Mandating RFID gate stickers for resident vehicles, visitor registration protocols, and installation of 16 high-definition night-vision cameras at vulnerable boundary fences.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> safeguarding resident families and properties is a paramount duty of the HOA Board of Directors;</p>
<p class='mb-3'><strong>WHEREAS,</strong> modernization of the Main Entrance and Gate 2 access control is necessary to expedite authorized resident entry while verifying visitor credentials;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that all resident motor vehicles must secure an official BN1 HOA RFID windshield tag before June 1, 2026, at a nominal cost of ₱250.00 per vehicle;</p>
<p class='mb-0'><strong>RESOLVED FURTHER,</strong> that the procurement and installation of 16 Hikvision IP security cameras covering dark perimeter sectors be immediately executed.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-005',
                'title' => 'Constitution and Appointment of the HOA Grievance, Conciliation, and Neighbor Mediation Committee',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_ADMINISTRATIVE,
                'status' => BoardResolution::STATUS_APPROVED,
                'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => 'Unanimous (7-0)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary)',
                'adopted_at' => Carbon::parse('2026-05-12'),
                'effective_date' => Carbon::parse('2026-05-15'),
                'summary' => 'Appointing three volunteer homeowner arbitrators to head the Grievance and Conciliation Committee for speedy, amicable settlement of neighborhood boundary and noise disputes.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> Section 14 of RA 9904 provides for the creation of internal dispute resolution mechanisms to settle homeowner disputes amicably prior to court or DHSUD intervention;</p>
<p class='mb-3'><strong>WHEREAS,</strong> maintaining neighborly harmony, quiet enjoyment, and mutual respect among residents is vital to community solidarity;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that the Board hereby appoints Atty. Fernando P. Dizon (Chairman), Prof. Elena M. Bautista (Member), and Engr. Rogelio C. Tan (Member) to serve on the BN1 Grievance and Conciliation Committee for a term of two years;</p>
<p class='mb-0'><strong>RESOLVED FURTHER,</strong> that all complaints regarding boundary disputes, pet disturbances, or noise pollution be referred to this committee for conciliation within fifteen (15) days of filing.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-006',
                'title' => 'Establishing Hybrid Quorum and Electronic Proxy Voting Guidelines for the 2026 Annual General Assembly',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_SPECIAL,
                'status' => BoardResolution::STATUS_APPROVED,
                'meeting_type' => BoardResolution::MEETING_GENERAL_ASSEMBLY,
                'voting_result' => 'Unanimous (7-0)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary), ELECOM Chairman Jaime L. Solis',
                'adopted_at' => Carbon::parse('2026-06-25'),
                'effective_date' => Carbon::parse('2026-07-01'),
                'summary' => 'Enabling authenticated online proxy submissions and hybrid attendance for homeowners unable to physically attend the Annual General Assembly.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> homeowner participation in the Annual General Assembly and Board Elections is essential for democratic representation;</p>
<p class='mb-3'><strong>WHEREAS,</strong> numerous homeowners are overseas Filipino workers (OFWs) or senior citizens who encounter difficulties attending in-person sessions at the Multi-Purpose Covered Court;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that an authenticated digital proxy portal via the BN1 HOA Service Portal is officially recognized for quorum calculation and proxy voting;</p>
<p class='mb-0'><strong>BE IT RESOLVED FINALLY,</strong> that the Election Committee (ELECOM) oversee electronic proxy verification to ensure one-homeowner-one-vote integrity.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-007',
                'title' => 'Proposed Revision of Multi-Purpose Hall and Sports Covered Court Rental Rates and Reservation Policies',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_POLICY,
                'status' => BoardResolution::STATUS_DRAFT,
                'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => 'Pending Board Deliberation',
                'signatories' => 'Vicente G. Cruz (Treasurer), Roberto T. Garcia (Director)',
                'adopted_at' => null,
                'effective_date' => null,
                'summary' => 'Drafting updated rental fee structures, security deposit terms, and noise curfew guidelines for private events hosted at the HOA Multi-Purpose Hall and Sports Pavilion.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> utility electricity rates and air conditioning maintenance costs for the Multi-Purpose Hall have increased over the past two fiscal years;</p>
<p class='mb-3'><strong>WHEREAS,</strong> a structured fee schedule with tiered resident discounts is necessary to sustain amenity upkeep;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that the revised hourly rates (₱1,200/hr for non-aircon, ₱2,500/hr for air-conditioned events) be published for homeowner public review and feedback prior to final ratification.</p>",
            ],
            [
                'resolution_number' => 'BR-2026-008',
                'title' => 'Repeal and Decommissioning of the 2025 Temporary Gate Perimeter Security Special Surcharge',
                'series_year' => 2026,
                'category' => BoardResolution::CATEGORY_FINANCE,
                'status' => BoardResolution::STATUS_REPEALED,
                'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => 'Unanimous (7-0)',
                'signatories' => 'Engr. Danilo S. Ramos (President), Vicente G. Cruz (Treasurer)',
                'adopted_at' => Carbon::parse('2026-07-15'),
                'effective_date' => Carbon::parse('2026-08-01'),
                'summary' => 'Repealing the ₱150.00 monthly special assessment fee enacted under BR-2025-014 following the full loan payoff for the Main Gate Guardhouse modernization.',
                'content' => "<p class='mb-3'><strong>WHEREAS,</strong> Board Resolution No. BR-2025-014 levied a temporary monthly assessment of ₱150.00 per household to finance emergency perimeter gate rebuilding;</p>
<p class='mb-3'><strong>WHEREAS,</strong> the Treasury reports that the project obligations have been fully liquidated with a modest surplus balance;</p>
<p class='mb-3'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> that the temporary assessment is hereby DECOMMISSIONED and REPEALED effective August 1, 2026, reverting monthly dues strictly to standard baseline dues.</p>",
            ],
        ];

        foreach ($resolutions as $data) {
            BoardResolution::updateOrCreate(
                ['resolution_number' => $data['resolution_number']],
                array_merge($data, [
                    'slug' => Str::slug($data['resolution_number'].' '.$data['title']),
                    'author_id' => $authorId,
                ])
            );
        }
    }
}
