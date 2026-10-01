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
