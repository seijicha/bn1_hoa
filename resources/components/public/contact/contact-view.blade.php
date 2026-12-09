<div>
    <!-- Hero Header Banner -->
    <x-commons.page-hero
        tag="CONTACT US"
        title="Reach the HOA office or a<br>specific department"
        subtitle="Walk in during office hours, call our hotlines, or email the HOA office for community inquiries and assistance."
    />

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-20">
        <!-- 1. 4-Column Quick Contact Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12 sm:mb-16">
            <!-- Card 1: Office Address -->
            <x-ui.card bodyClass="p-6 flex flex-col">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="map-pin" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Office address</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    BN1HOA OFFICE, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal
                </p>
            </x-ui.card>

            <!-- Card 2: Contact Numbers -->
            <x-ui.card bodyClass="p-6 flex flex-col">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="phone" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Contact numbers</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    Landline: <a href="tel:0281234567" class="text-primary underline underline-offset-4">(02) 8123 4567</a><br>
                    Mobile: <a href="tel:09178452210" class="text-primary underline underline-offset-4">0917 845 2210</a>
                </p>
            </x-ui.card>

            <!-- Card 3: Email -->
            <x-ui.card bodyClass="p-6 flex flex-col">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="mail" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Email</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    <a href="mailto:bagongnayon1hoa@gmail.com" class="break-all text-primary underline underline-offset-4">bagongnayon1hoa@gmail.com</a>
                </p>
            </x-ui.card>

            <!-- Card 4: Office Hours -->
            <x-ui.card bodyClass="p-6 flex flex-col">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="clock" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Office hours</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    Monday &ndash; Friday: 8:00 AM &ndash; 5:00 PM<br>
                    Saturday: 8:00 AM &ndash; 12:00 NN<br>
                    Sunday &amp; Holidays: Closed
                </p>
            </x-ui.card>
        </div>

        <!-- 2. Split 2-Column Section: Inquiry Form & FAQs -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- Left: Message the HOA office form -->
            <x-ui.card bodyClass="p-6 sm:p-8 lg:p-9" id="contact-inquiry">
                <div class="mb-6">
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">SEND AN INQUIRY</div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 m-0 mb-2 leading-snug">Message the HOA office</h2>
                    <p class="text-sm leading-relaxed text-slate-600 m-0">
                        Inquiries are answered within two working days. For urgent matters, please call the HOA office hotline instead.
                    </p>
                </div>

                @if (session('success'))
                    <x-commons.notice-box variant="primary" icon="check-circle" title="Inquiry received" class="m-0 mb-5">
                        {{ session('success') }}
                    </x-commons.notice-box>
                @endif

                <form id="publicInquiryForm" method="POST" action="{{ route('public.contact.inquiry') }}" class="flex flex-col gap-5">
                    @csrf
                    <x-ui.input id="inq_name" name="name" label="Full name" :value="auth()->user()?->name" placeholder="Juan Dela Cruz" required wrapperClass="m-0" />
                    <div class="grid gap-4 sm:grid-cols-2 items-start">
                        <x-ui.input id="inq_email" name="email" type="email" label="Email address" :value="auth()->user()?->email" placeholder="juan@example.com" required wrapperClass="m-0" />
                        <x-ui.input id="inq_phone" name="phone" type="tel" label="Contact number" :value="auth()->user()?->mobile_number" placeholder="0917 000 0000" wrapperClass="m-0" />
                    </div>
                    <x-ui.select id="inq_topic" name="topic" label="Topic" required wrapperClass="m-0" :selected="old('topic', 'General inquiry')" :options="\App\Models\CommunityInquiry::TOPICS" />
                    <x-ui.textarea id="inq_message" name="message" label="Message" placeholder="Share the details of your inquiry so the HOA office can assist you..." rows="4" required wrapperClass="m-0" />
                    <div class="pt-1">
                        <x-ui.button id="submitInquiryBtn" type="submit" icon="send">Send inquiry</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            <!-- Right: Frequently Asked Questions Accordion -->
            <x-ui.card bodyClass="p-6 sm:p-8 lg:p-9" id="community-faqs">
                <div class="mb-4">
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">FAQ</div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 m-0 leading-snug">Frequently asked questions</h2>
                </div>

                <div class="flex flex-col divide-y divide-slate-200" id="faqAccordion">
                    <x-commons.accordion-item question="Who may become a member of the association?">
                        All registered homeowners, title holders, and legitimate long-term residents of Barangay Bagong Nayon 1 are eligible for association membership upon submission of property documentation and registration with the HOA Secretariat.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="How much are the monthly association dues and where do I pay?">
                        Monthly association dues are &#8369;350.00 per residential household, due on or before the 15th of each month. Payments can be made directly at the HOA administration office or via online bank transfer through the resident portal.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="How far in advance should I reserve a facility?">
                        Facility reservations (Covered Court, Multipurpose Hall) should be booked at least 7 to 14 days in advance to ensure availability and proper scheduling confirmation.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="What do I do during an emergency inside the community?">
                        Immediately contact the HOA office hotline at 0917 845 2210 / (02) 8123 4567, or call the local Antipolo emergency dispatch and barangay outposts for rapid response.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="Can non-residents rent the community facilities?">
                        Yes, non-residents may rent designated community facilities subject to standard non-resident rates, advance scheduling, and approval from the HOA administrative board. Please visit our <a href="{{ route('public.amenities') }}" class="text-primary font-semibold underline hover:text-primary-hover">Amenities</a> page for details.
                    </x-commons.accordion-item>
                </div>
            </x-ui.card>
        </div>
    </div>

</div>
