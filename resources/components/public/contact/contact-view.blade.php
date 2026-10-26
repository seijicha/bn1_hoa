<div>
    <!-- Hero Header Banner -->
    <x-commons.page-hero
        tag="CONTACT US"
        title="Reach the HOA office, the<br>guardhouse, or a specific<br>department"
        subtitle="Walk in during office hours, call the hotlines, or email the HOA office. Emergency and security lines are answered 24 hours a day."
    />

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-20">
        <!-- 1. 4-Column Quick Contact Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Card 1: Office Address -->
            <x-ui.card bodyClass="p-6 flex flex-col">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="map-pin" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Office address</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    HOA Administration Building, Sampaguita St. cor. Ilang-Ilang St., Bagong Nayon 1, Brgy. Mayamot, Antipolo City, Rizal 1870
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
                    <a href="mailto:admin@bagongnayon1hoa.org" class="break-all text-primary underline underline-offset-4">admin@bagongnayon1hoa.org</a>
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
                    Sunday &amp; Holidays: Closed<br>
                    <span class="text-slate-400 text-xs">(Guardhouse open 24/7)</span>
                </p>
            </x-ui.card>
        </div>

        <!-- 2. Split 2-Column Section: Inquiry Form & FAQs -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- Left: Message the HOA office form -->
            <x-ui.card bodyClass="p-6 sm:p-9" id="contact-inquiry">
                <div class="mb-6">
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-1.5">SEND AN INQUIRY</div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 m-0 mb-2 leading-tight">Message the HOA office</h2>
                    <p class="text-sm leading-normal text-slate-500 m-0">
                        Inquiries are answered within two working days. For urgent matters, please call the guardhouse hotline instead.
                    </p>
                </div>

                <x-commons.notice-box variant="info" icon="info" title="Online inquiries are not available yet" class="mb-5">
                    Please email or call the HOA office. This form does not send a message or create an inquiry ticket.
                </x-commons.notice-box>
                <form id="publicInquiryForm" x-data x-on:submit.prevent class="space-y-4">
                    <x-ui.input id="inq_name" name="name" label="Full name" required disabled wrapperClass="m-0" />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.input id="inq_email" name="email" type="email" label="Email address" required disabled wrapperClass="m-0" />
                        <x-ui.input id="inq_phone" name="phone" type="tel" label="Contact number" disabled wrapperClass="m-0" />
                    </div>
                    <x-ui.select id="inq_topic" name="topic" label="Topic" required disabled wrapperClass="m-0" :options="['General inquiry', 'Dues & billing', 'Facility rental', 'Maintenance / public works', 'Community suggestion']" />
                    <x-ui.textarea id="inq_message" name="message" label="Message" rows="4" required disabled />
                    <div class="flex flex-wrap items-center gap-3">
                        <x-ui.button id="submitInquiryBtn" type="submit" icon="send" disabled>Send inquiry</x-ui.button>
                        <x-ui.button href="mailto:admin@bagongnayon1hoa.org" variant="outline" icon="mail">Email the HOA office</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            <!-- Right: Frequently Asked Questions Accordion -->
            <x-ui.card bodyClass="p-6 sm:p-9" id="community-faqs">
                <div class="mb-5">
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-1.5">FAQ</div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 m-0 leading-tight">Frequently asked questions</h2>
                </div>

                <div class="flex flex-col mt-2 divide-y divide-slate-200" id="faqAccordion">
                    <x-commons.accordion-item question="Who may become a member of the association?">
                        All registered homeowners, title holders, and legitimate long-term residents of Barangay Bagong Nayon 1 are eligible for association membership upon submission of property documentation and registration with the HOA Secretariat.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="How much are the monthly association dues and where do I pay?">
                        Monthly association dues are &#8369;350.00 per residential household, due on or before the 15th of each month. Payments can be made directly at the HOA administration office or via online bank transfer through the resident portal.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="How far in advance should I reserve a facility?">
                        Facility reservations (Clubhouse, Basketball Court, Function Hall) should be booked at least 7 to 14 days in advance to ensure availability and proper scheduling confirmation.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="What do I do during an emergency inside the community?">
                        Immediately contact the 24/7 Guardhouse hotline at 0917 845 2210 / (02) 8123 4567, or call the local Antipolo emergency dispatch and barangay security outposts for rapid response.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="Can non-residents rent the community facilities?">
                        Yes, non-residents may rent designated community facilities subject to standard non-resident rates, advance scheduling, and approval from the HOA administrative board. Please visit our <a href="{{ route('public.amenities') }}" class="text-primary font-semibold underline hover:text-primary-hover">Amenities</a> page for details.
                    </x-commons.accordion-item>
                </div>
            </x-ui.card>
        </div>
    </div>

</div>
