<div>
    <!-- Page Header Banner -->
    <x-commons.page-hero
        tag="ADVISORIES"
        title="Official community<br>announcements and notices"
        subtitle="All advisories issued by the Board, committees, and the security office are posted here. Emergency and urgent notices appear first."
    />

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
        <!-- Search & Category Filters -->
        <x-commons.search-filter
            searchId="advisorySearch"
            searchName="search"
            placeholder="Search advisories by keyword, topic, or affected area"
            countBadge="8 advisories"
            countId="advisoryCountBadge"
            filterGroupId="advisoryCategoryFilters"
            :categories="[
                ['label' => 'All', 'category' => 'all', 'active' => true],
                ['label' => 'Emergency', 'category' => 'emergency'],
                ['label' => 'Security', 'category' => 'security'],
                ['label' => 'Maintenance', 'category' => 'maintenance'],
                ['label' => 'Community Event', 'category' => 'events'],
                ['label' => 'General Announcement', 'category' => 'general'],
            ]"
        />

        <!-- Advisories List -->
        <div class="flex flex-col gap-5 mb-14" id="advisoriesList">
            <!-- Advisory 1: Water Service Interruption (Pinned / Featured) -->
            <x-commons.advisory-card
                title="Scheduled Water Service Interruption — Phases 3 and 4"
                ref="adv-2026-041"
                category="Emergency"
                categoryType="emergency"
                :isPinned="true"
                :isUrgent="true"
                date="September 11, 2026"
                office="HOA Utilities Committee / Manila Water Coordination Desk"
                affected="Phase 3 (Blocks 12–19) and Phase 4 (Blocks 20–27)"
                schedule="September 15, 2026, 10:00 PM – September 16, 2026, 5:00 AM"
                summary="Water service will be temporarily shut off for emergency repair of the main distribution line along Sampaguita Street."
                content="<p class='font-semibold text-slate-800 mb-2'>Water service will be temporarily shut off for emergency repair of the main distribution line along Sampaguita Street.</p><p class='mb-2'>An emergency repair of a ruptured 150mm distribution line will require a full shutdown of water service in the affected phases.</p><p class='mb-2'>Residents are advised to store enough water for drinking and household use before the shutdown begins.</p><p class='mb-2'>Two water tankers will be stationed at the Covered Court and the Phase 4 Basketball Court for the duration of the interruption.</p><p class='mb-0'>Normal pressure may take up to three hours to stabilize after service is restored. Discolored water should be flushed before use.</p>"
                advisoryId="1"
            />

            <!-- Advisory 2: Digital Guest Gate Pass (Pinned / Featured) -->
            <x-commons.advisory-card
                title="Strict Implementation of the Digital Guest Gate Pass"
                ref="adv-2026-040"
                category="Security"
                categoryType="security"
                :isPinned="true"
                date="September 8, 2026"
                office="HOA Security Committee"
                affected="All Gates (Gate 1 Main, Gate 2 East, Gate 3 Service)"
                schedule="Effective October 1, 2026 (Permanent Policy)"
                summary="Beginning October 1, all visitors must present a digital gate pass with a valid QR code before entry at the main gate."
                content="<p class='font-semibold text-slate-800 mb-2'>Beginning October 1, 2026, all visitors, delivery drivers, and service personnel must present a digital gate pass with a valid QR code before entry at any village gate.</p><p class='mb-2'>Paper gate passes will no longer be issued at the guardhouse starting October 15, 2026.</p><p class='mb-2'>Residents may generate guest passes online through this portal or at the HOA Secretariat Office during regular office hours.</p><p class='mb-2'>Visitors without a digital pass will be required to contact their host resident directly from the gate holding area before entry is granted.</p><p class='mb-0'>For inquiries, please contact the Security Office at (02) 8696-1234 or email security@bagongnayon1hoa.org.</p>"
                advisoryId="2"
            />

            <!-- Advisory 3: Annual General Assembly -->
            <x-commons.advisory-card
                title="Annual General Homeowners Meeting and Assembly 2026"
                ref="adv-2026-039"
                category="Community Event"
                categoryType="events"
                date="September 1, 2026"
                office="HOA Election Committee (ELECOM)"
                affected="All Registered Homeowners"
                schedule="Sunday, October 25, 2026, 9:00 AM – 3:00 PM"
                summary="Pursuant to the HOA By-Laws, the Annual General Homeowners Meeting will convene at the BN1 Covered Court. Quorum of 50% + 1 required."
                content="<p class='font-semibold text-slate-800 mb-2'>Pursuant to Article V of the BN1 HOA By-Laws, the 2026 Annual General Assembly will convene at the BN1 Covered Court on Sunday, October 25, 2026.</p><p class='mb-2'>Agenda includes: President's Annual Report, Treasurer's Audited Financial Statement, Proposed 2027 Budget, and the Election of five (5) new members of the Board of Directors.</p><p class='mb-2'>Quorum requirement is 50% + 1 of active members in good standing. Proxy forms must be submitted to the Secretariat not later than October 20, 2026.</p><p class='mb-0'>Free lunch and registration kits will be provided to all registered attendees.</p>"
                advisoryId="3"
            />

            <!-- Advisory 4: Road Resurfacing -->
            <x-commons.advisory-card
                title="Road Resurfacing and Drainage Clearing on Narra Avenue"
                ref="adv-2026-038"
                category="Maintenance"
                categoryType="maintenance"
                date="August 27, 2026"
                office="HOA Infrastructure & Maintenance Committee"
                affected="Narra Avenue (Between Blocks 4 and 9)"
                schedule="September 20 – 24, 2026, 8:00 AM – 5:00 PM daily"
                summary="One-lane traffic will be in effect on Narra Avenue during asphalt overlay and drainage desilting works. Please follow posted detours."
                content="<p class='font-semibold text-slate-800 mb-2'>Road resurfacing and drainage clearing works will commence on Narra Avenue beginning September 20, 2026.</p><p class='mb-2'>One-lane alternating traffic will be implemented. Security guards and marshals will direct traffic at both ends of the construction zone.</p><p class='mb-2'>Street parking along Narra Avenue will be strictly prohibited for the duration of the project. Vehicles parked in the work zone will be towed to the designated holding area.</p><p class='mb-0'>Residents of Blocks 4 through 9 are advised to use the Acacia Street detour during peak morning and afternoon hours.</p>"
                advisoryId="4"
            />

            <!-- Advisory 5: Solid Waste Collection -->
            <x-commons.advisory-card
                title="Revised Solid Waste Segregation Guidelines and Pickup Schedule"
                ref="adv-2026-037"
                category="General Announcement"
                categoryType="general"
                date="August 20, 2026"
                office="HOA Environment Committee / Barangay Solid Waste Desk"
                affected="All Phases and Blocks"
                schedule="Effective September 1, 2026 (Biodegradable: MWF | Non-bio: TThS)"
                summary="The HOA in coordination with the Barangay is enforcing the strict 'No Segregation, No Collection' policy. Fines apply for non-compliance."
                content="<p class='font-semibold text-slate-800 mb-2'>In accordance with RA 9003 and Barangay Ordinance 2024-03, strict waste segregation at source is mandatory for all households.</p><p class='mb-2'>Biodegradable (wet) waste collection: Monday, Wednesday, Friday starting at 6:00 AM.</p><p class='mb-2'>Non-biodegradable / Residual waste collection: Tuesday, Thursday, Saturday starting at 6:00 AM.</p><p class='mb-2'>Recyclable materials and hazardous/electronic waste: Every second Saturday of the month at the Barangay MRF drop-off point.</p><p class='mb-0'>A penalty of ₱500 per violation will be charged to the homeowner's account after one warning.</p>"
                advisoryId="5"
            />

            <!-- Advisory 6: Sports Complex Booking -->
            <x-commons.advisory-card
                title="Covered Court and Sports Complex Booking Policy for Q4 2026"
                ref="adv-2026-036"
                category="Community Event"
                categoryType="events"
                date="August 15, 2026"
                office="HOA Sports & Recreation Committee"
                affected="Covered Court, Tennis Court, and Sports Lounge"
                schedule="Bookings open September 1, 2026 for October – December slots"
                summary="Online reservation for the BN1 Covered Court and sports amenities for Q4 opens on September 1. Advance payment is required."
                content="<p class='font-semibold text-slate-800 mb-2'>The Sports & Recreation Committee announces the opening of facility reservations for the fourth quarter of 2026.</p><p class='mb-2'>All reservations must be made through this online portal at least seven (7) days prior to the requested date.</p><p class='mb-2'>A 50% down payment is required within 48 hours of reservation confirmation to secure the slot.</p><p class='mb-0'>For community league and tournament applications, contact sports@bagongnayon1hoa.org.</p>"
                advisoryId="6"
            />

            <!-- Advisory 7: Anti-Rabies Vaccination -->
            <x-commons.advisory-card
                title="Free Anti-Rabies Vaccination and Pet Registration Caravan"
                ref="adv-2026-035"
                category="General Announcement"
                categoryType="general"
                date="August 10, 2026"
                office="HOA Health & Community Welfare Committee / City Vet"
                affected="Phase 1 Multi-Purpose Hall Grounds"
                schedule="Saturday, September 26, 2026, 8:00 AM – 2:00 PM"
                summary="Free anti-rabies shots for dogs and cats in partnership with the City Veterinary Office. Bring your pet's health card if available."
                content="<p class='font-semibold text-slate-800 mb-2'>The BN1 HOA Health Committee, in partnership with the City Veterinary Services Office, will hold a free pet vaccination caravan.</p><p class='mb-2'>Services offered: Free anti-rabies vaccination, free deworming for puppies/kittens, microchipping at a subsidized rate, and HOA Pet ID registration.</p><p class='mb-2'>Pets must be at least three (3) months old, healthy, and on leash or in carriers.</p><p class='mb-0'>One pet per handler recommended. First come, first served; 200 vaccine doses available.</p>"
                advisoryId="7"
            />

            <!-- Advisory 8: CCTV Network Upgrade -->
            <x-commons.advisory-card
                title="CCTV Network Upgrade and Fiber Backbone Installation Completed"
                ref="adv-2026-034"
                category="Security"
                categoryType="security"
                date="August 3, 2026"
                office="HOA Security & IT Committees"
                affected="Main Perimeter, Gate 1, Gate 2, and All Intersections"
                schedule="Completed August 1, 2026 (Operational)"
                summary="The high-definition CCTV security network covering 32 village intersections and all entry gates is now fully operational."
                content="<p class='font-semibold text-slate-800 mb-2'>The Board is pleased to announce the completion of the Phase 2 Village Security Infrastructure Project.</p><p class='mb-2'>Thirty-two (32) new high-definition IP cameras equipped with night-vision and automatic license plate recognition (ALPR) have been installed.</p><p class='mb-2'>All cameras are monitored 24/7 from the central Security Operations Command Center at the Main Gate Guardhouse.</p><p class='mb-0'>Incident footage requests may be filed at the Security Office by authorized homeowners within 14 days of an occurrence.</p>"
                advisoryId="8"
            />
        </div>

        <!-- No Results Found State -->
        <div id="noAdvisoriesFound" class="hidden text-center py-16 px-4 bg-white border border-slate-200 rounded-2xl">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <x-ui.icon name="search" :size="24" />
            </div>
            <h4 class="font-serif text-lg font-bold text-slate-800 mb-1">No advisories match your search</h4>
            <p class="text-sm text-slate-500 max-w-sm mx-auto">Try adjusting your keywords or switching to "All" categories to see other notices.</p>
        </div>

        <!-- Full Announcement Modal Component -->
        <x-public.advisories.view-advisory-modal />
    </div>
</div>
