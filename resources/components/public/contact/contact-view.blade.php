<div>
    <!-- Hero Header Banner -->
    <x-commons.page-hero
        tag="CONTACT US"
        title="Reach the HOA office, the<br>guardhouse, or a specific<br>department"
        subtitle="Walk in during office hours, call the hotlines, or send an inquiry online. Emergency and security lines are answered 24 hours a day."
    />

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-14 pb-20">
        <!-- 1. 4-Column Quick Contact Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Card 1: Office Address -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="map-pin" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Office address</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    HOA Administration Building, Sampaguita St. cor. Ilang-Ilang St., Bagong Nayon 1, Brgy. Mayamot, Antipolo City, Rizal 1870
                </p>
            </div>

            <!-- Card 2: Contact Numbers -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="phone" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Contact numbers</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    Landline: (02) 8123 4567<br>
                    Mobile: 0917 845 2210
                </p>
            </div>

            <!-- Card 3: Email -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
                <div class="text-accent mb-4 inline-flex items-center">
                    <x-ui.icon name="mail" :size="20" />
                </div>
                <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Email</h3>
                <p class="text-sm leading-relaxed text-slate-600 m-0">
                    admin@bagongnayon1hoa.org
                </p>
            </div>

            <!-- Card 4: Office Hours -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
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
            </div>
        </div>

        <!-- 2. Split 2-Column Section: Inquiry Form & FAQs -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- Left: Message the HOA office form -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-9 shadow-sm" id="contact-inquiry">
                <div class="mb-6">
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-1.5">SEND AN INQUIRY</div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 m-0 mb-2 leading-tight">Message the HOA office</h2>
                    <p class="text-sm leading-normal text-slate-500 m-0">
                        Inquiries are answered within two working days. For urgent matters, please call the guardhouse hotline instead.
                    </p>
                </div>

                <form id="publicInquiryForm" onsubmit="return false;" class="flex flex-col gap-5">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="inq_name" class="text-xs sm:text-sm font-semibold text-slate-700">Full name <span class="text-red-500 ml-0.5" aria-hidden="true">*</span></label>
                        <input type="text" id="inq_name" name="name" class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border border-slate-300 rounded-md transition focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="inq_email" class="text-xs sm:text-sm font-semibold text-slate-700">Email address <span class="text-red-500 ml-0.5" aria-hidden="true">*</span></label>
                            <input type="email" id="inq_email" name="email" class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border border-slate-300 rounded-md transition focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary" required>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="inq_phone" class="text-xs sm:text-sm font-semibold text-slate-700">Contact number</label>
                            <input type="tel" id="inq_phone" name="phone" class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border border-slate-300 rounded-md transition focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary">
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="inq_topic" class="text-xs sm:text-sm font-semibold text-slate-700">Topic <span class="text-red-500 ml-0.5" aria-hidden="true">*</span></label>
                        <div class="relative w-full">
                            <select id="inq_topic" name="topic" class="w-full px-3.5 py-2.5 pr-10 text-sm text-slate-900 bg-white border border-slate-300 rounded-md appearance-none cursor-pointer transition focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary" required>
                                <option value="General inquiry" selected>General inquiry</option>
                                <option value="Dues & billing">Dues &amp; billing</option>
                                <option value="Facility rental">Facility rental</option>
                                <option value="Gate pass assistance">Gate pass assistance</option>
                                <option value="Maintenance / public works">Maintenance / public works</option>
                                <option value="Complaint / dispute">Complaint / dispute</option>
                            </select>
                            <div class="absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500 flex items-center">
                                <x-ui.icon name="chevron-down" :size="16" />
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-ui.textarea
                            id="inq_message"
                            name="message"
                            label="Message"
                            rows="5"
                            required
                        />
                    </div>

                    <div class="mt-2">
                        <x-ui.button type="button" variant="primary" icon="send" id="submitInquiryBtn">
                            Send inquiry
                        </x-ui.button>
                    </div>
                </form>
            </div>

            <!-- Right: Frequently Asked Questions Accordion -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-9 shadow-sm" id="community-faqs">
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

                    <x-commons.accordion-item question="How do I request a guest gate pass?">
                        Residents can generate a digital Guest Gate Pass online through the <a href="{{ route('public.guest-gate-pass') }}" class="text-primary font-semibold underline hover:text-primary-hover">Guest Gate Pass</a> page or Resident Portal with a valid QR code, or have their guests register at the gatehouse upon arrival.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="How far in advance should I reserve a facility?">
                        Facility reservations (Clubhouse, Basketball Court, Function Hall) should be booked at least 7 to 14 days in advance to ensure availability and proper scheduling confirmation.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="What do I do during an emergency inside the community?">
                        Immediately contact the 24/7 Guardhouse hotline at 0917 845 2210 / (02) 8123 4567, or call the local Antipolo emergency dispatch and barangay security outposts for rapid response.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="How are complaints between neighbors handled?">
                        Neighbor disputes and grievances can be filed formally through the HOA Grievance Committee via the inquiry desk or in person at the office, where confidential mediation sessions are arranged.
                    </x-commons.accordion-item>

                    <x-commons.accordion-item question="Can non-residents rent the community facilities?">
                        Yes, non-residents may rent designated community facilities subject to standard non-resident rates, advance scheduling, and approval from the HOA administrative board. Please visit our <a href="{{ route('public.amenities') }}" class="text-primary font-semibold underline hover:text-primary-hover">Amenities</a> page for details.
                    </x-commons.accordion-item>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Inquiry Submitted Acknowledgment -->
    <div id="inquirySubmittedModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 items-center justify-center p-4 sm:p-6 hidden" role="dialog" aria-modal="true">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 sm:p-8 relative">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-primary text-white inline-flex items-center justify-center shrink-0">
                        <x-ui.icon name="mail-check" :size="18" />
                    </div>
                    <h3 class="m-0 font-bold text-base text-slate-900">Inquiry Received</h3>
                </div>
                <button type="button" class="text-slate-400 hover:text-slate-700 hover:bg-slate-100 p-1.5 rounded-md transition inline-flex items-center justify-center cursor-pointer" id="closeInquiryModalBtn" aria-label="Close modal">
                    <x-ui.icon name="x" :size="20" />
                </button>
            </div>
            <div class="py-6 text-center">
                <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                    Thank you for reaching out to Barangay Bagong Nayon 1 HOA! Your inquiry ticket has been logged with the Secretariat desk. A representative will contact you via email or phone within 2 business days.
                </p>
                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-500 mb-6">
                    Ticket Reference: <strong class="font-mono text-primary font-bold">INQ-BN1-{{ rand(10000, 99999) }}</strong>
                </div>
                <x-ui.button type="button" variant="primary" size="sm" id="dismissInquiryModalBtn">
                    Return to Contact Page
                </x-ui.button>
            </div>
        </div>
    </div>
</div>
