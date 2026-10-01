<div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-9 shadow-sm" id="community-faqs">
    <div class="mb-5">
        <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-1.5">FAQ</div>
        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 m-0 leading-tight">Frequently asked questions</h2>
    </div>

    <div class="flex flex-col mt-2 divide-y divide-slate-200" id="faqAccordion">
        <!-- Item 1 -->
        <x-ui.accordion-item question="Who may become a member of the association?">
            All registered homeowners, title holders, and legitimate long-term residents of Barangay Bagong Nayon 1 are eligible for association membership upon submission of property documentation and registration with the HOA Secretariat.
        </x-ui.accordion-item>

        <!-- Item 2 -->
        <x-ui.accordion-item question="How much are the monthly association dues and where do I pay?">
            Monthly association dues are &#8369;350.00 per residential household, due on or before the 15th of each month. Payments can be made directly at the HOA administration office or via online bank transfer through the resident portal.
        </x-ui.accordion-item>

        <!-- Item 3 -->
        <x-ui.accordion-item question="How do I request a guest gate pass?">
            Residents can generate a digital Guest Gate Pass online through the <a href="{{ route('public.guest-gate-pass') }}" class="text-primary font-semibold underline hover:text-primary-hover">Guest Gate Pass</a> page or Resident Portal with a valid QR code, or have their guests register at the gatehouse upon arrival.
        </x-ui.accordion-item>

        <!-- Item 4 -->
        <x-ui.accordion-item question="How far in advance should I reserve a facility?">
            Facility reservations (Clubhouse, Basketball Court, Function Hall) should be booked at least 7 to 14 days in advance to ensure availability and proper scheduling confirmation.
        </x-ui.accordion-item>

        <!-- Item 5 -->
        <x-ui.accordion-item question="What do I do during an emergency inside the community?">
            Immediately contact the 24/7 Guardhouse hotline at 0917 845 2210 / (02) 8123 4567, or call the local Antipolo emergency dispatch and barangay security outposts for rapid response.
        </x-ui.accordion-item>

        <!-- Item 6 -->
        <x-ui.accordion-item question="How are complaints between neighbors handled?">
            Neighbor disputes and grievances can be filed formally through the HOA Grievance Committee via the inquiry desk or in person at the office, where confidential mediation sessions are arranged.
        </x-ui.accordion-item>

        <!-- Item 7 -->
        <x-ui.accordion-item question="Can non-residents rent the community facilities?">
            Yes, non-residents may rent designated community facilities subject to standard non-resident rates, advance scheduling, and approval from the HOA administrative board. Please visit our <a href="{{ route('public.amenities') }}" class="text-primary font-semibold underline hover:text-primary-hover">Amenities</a> page for details.
        </x-ui.accordion-item>
    </div>
</div>
