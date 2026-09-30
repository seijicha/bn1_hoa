<!-- Advisory Details Modal -->
<div id="advisoryDetailsModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 items-center justify-center p-4 sm:p-6 hidden" role="dialog" aria-modal="true">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-screen overflow-y-auto p-6 sm:p-10 relative">
        <!-- Top Row: Category Badge & Clean Close Button -->
        <div class="flex items-center justify-between mb-4">
            <span id="modalCategory" class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border bg-red-100 text-red-700 border-red-200">Emergency</span>
            <button type="button" id="closeAdvisoryModalBtn" aria-label="Close modal" class="text-slate-400 hover:text-slate-700 hover:bg-slate-100 p-1.5 rounded-md transition inline-flex items-center justify-center cursor-pointer">
                <x-ui.icon name="x" :size="20" />
            </button>
        </div>

        <!-- Title -->
        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 leading-tight mb-2.5" id="modalTitle">Scheduled Water Service Interruption &mdash; Phases 3 and 4</h2>

        <!-- Reference & Meta Info -->
        <div class="text-xs sm:text-sm text-slate-500 mb-6 leading-relaxed" id="modalMetaLine">
            Reference <span id="modalRefCode" class="font-mono">adv-2026-041</span> &middot; Posted <span id="modalDate">September 11, 2026</span> &middot; Issued by <span id="modalOffice">HOA Utilities Committee / Manila Water Coordination Desk</span>
        </div>

        <!-- Main Announcement Body -->
        <div class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6 font-normal space-y-3" id="modalContent">
            Announcement details
        </div>

        <!-- Details Key-Value Box -->
        <div class="bg-primary-light rounded-xl p-5 sm:p-6 flex flex-col gap-3 text-sm leading-relaxed border border-emerald-100">
            <div class="flex flex-col sm:flex-row sm:items-baseline gap-1 sm:gap-4" id="modalScheduleRow">
                <span class="font-bold text-slate-900 sm:w-36 shrink-0">Schedule</span>
                <span class="text-slate-600 flex-1" id="modalSchedule">September 15, 2026, 10:00 PM &ndash; September 16, 2026, 5:00 AM</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-baseline gap-1 sm:gap-4" id="modalAffectedRow">
                <span class="font-bold text-slate-900 sm:w-36 shrink-0">Affected areas</span>
                <span class="text-slate-600 flex-1" id="modalAffected">Phase 3 (Blocks 12–19) and Phase 4 (Blocks 20–27)</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-baseline gap-1 sm:gap-4" id="modalOfficeRow">
                <span class="font-bold text-slate-900 sm:w-36 shrink-0">Issuing office</span>
                <span class="text-slate-600 flex-1" id="modalSignoffOffice">HOA Utilities Committee / Manila Water Coordination Desk</span>
            </div>
        </div>
    </div>
</div>
