<x-ui.modal id="view-advisory-modal" title="Notice Dossier & Preview" size="lg">
    <div class="space-y-5">
        <!-- Top Metadata Header -->
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
            <div class="flex items-center gap-2 flex-wrap">
                <span id="view_advisory_category" class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border bg-slate-100 text-slate-700 border-slate-200">
                    General Announcement
                </span>
                <span id="view_advisory_pinned" class="hidden inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                    <x-ui.icon name="pin" :size="12" /> Pinned
                </span>
                <span id="view_advisory_urgent" class="hidden inline-flex items-center bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-full tracking-wide">
                    Urgent
                </span>
                <span id="view_advisory_status" class="inline-flex items-center text-xs font-medium px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Published
                </span>
            </div>
            <span id="view_advisory_ref" class="text-xs font-mono font-bold text-slate-500">
                adv-2026-000
            </span>
        </div>

        <!-- Title -->
        <div>
            <h2 id="view_advisory_title" class="font-serif text-xl sm:text-2xl font-bold text-slate-900 leading-snug m-0">
                Notice Title
            </h2>
            <p id="view_advisory_date" class="text-xs text-slate-400 mt-1 m-0">
                Published on September 11, 2026
            </p>
        </div>

        <!-- Operational Info Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 text-xs">
            <div>
                <span class="text-3xs uppercase tracking-wider font-bold text-slate-400 block mb-0.5">Issuing Office</span>
                <span id="view_advisory_office" class="font-semibold text-slate-800 block">HOA Administration Office</span>
            </div>
            <div>
                <span class="text-3xs uppercase tracking-wider font-bold text-slate-400 block mb-0.5">Coverage / Affected Areas</span>
                <span id="view_advisory_affected" class="font-semibold text-slate-800 block">General Community</span>
            </div>
            <div class="sm:col-span-2">
                <span class="text-3xs uppercase tracking-wider font-bold text-slate-400 block mb-0.5">Schedule / Effective Window</span>
                <span id="view_advisory_schedule" class="font-semibold text-slate-800 block">N/A</span>
            </div>
        </div>

        <!-- Summary Callout -->
        <div class="p-3 bg-amber-50/60 border border-amber-200/70 rounded-xl text-xs text-amber-900">
            <span class="font-bold block mb-1">Executive Summary:</span>
            <p id="view_advisory_summary" class="m-0 leading-relaxed text-amber-950 font-medium"></p>
        </div>

        <!-- Detailed Content -->
        <div class="border-t border-slate-100 pt-3">
            <span class="text-3xs uppercase tracking-wider font-bold text-slate-400 block mb-2">Detailed Notice Content</span>
            <div id="view_advisory_content" class="text-xs text-slate-700 space-y-2 leading-relaxed bg-white border border-slate-200 rounded-xl p-4 max-h-72 overflow-y-auto">
            </div>
        </div>

        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Close
            </x-ui.button>
            <x-ui.button type="button" variant="primary" id="view_advisory_edit_btn" icon="edit-3">
                Edit Notice
            </x-ui.button>
        </div>
    </div>
</x-ui.modal>
