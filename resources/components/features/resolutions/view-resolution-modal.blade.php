<x-ui.modal id="view-resolution-modal" title="Official Board Resolution Dossier" size="xl">
    <div class="space-y-6" data-view-resolution-container>
        <!-- Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono font-bold text-sm text-slate-900 px-2 py-0.5 bg-white border border-slate-200 rounded shadow-2xs" data-view-number>
                        BR-2026-001
                    </span>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700" data-view-category>
                        Policy & House Rules
                    </span>
                </div>
                <div class="text-xs text-slate-500">
                    Series of <span data-view-year class="font-semibold text-slate-700">2026</span> &bull; Enacted by Bagong Nayon 1 Board of Directors
                </div>
            </div>
            <div class="shrink-0" data-view-status-badge>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span data-view-status-text>Approved & Enacted</span>
                </span>
            </div>
        </div>

        <!-- Official Resolution Title -->
        <div>
            <h3 class="text-lg font-bold text-slate-950 font-display leading-snug m-0" data-view-title>
                Resolution Title Placeholder
            </h3>
        </div>

        <!-- Legislative Metadata Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="p-3 bg-white border border-slate-200 rounded-lg">
                <span class="text-3xs uppercase tracking-wider font-semibold text-slate-400 block">Meeting Type</span>
                <span class="text-xs font-medium text-slate-800 mt-0.5 block" data-view-meeting-type>Regular Board Meeting</span>
            </div>
            <div class="p-3 bg-white border border-slate-200 rounded-lg">
                <span class="text-3xs uppercase tracking-wider font-semibold text-slate-400 block">Date Adopted</span>
                <span class="text-xs font-medium text-slate-800 mt-0.5 block" data-view-adopted-date>January 10, 2026</span>
            </div>
            <div class="p-3 bg-white border border-slate-200 rounded-lg">
                <span class="text-3xs uppercase tracking-wider font-semibold text-slate-400 block">Effective Date</span>
                <span class="text-xs font-medium text-slate-800 mt-0.5 block" data-view-effective-date>January 15, 2026</span>
            </div>
            <div class="p-3 bg-white border border-slate-200 rounded-lg">
                <span class="text-3xs uppercase tracking-wider font-semibold text-slate-400 block">Voting Result</span>
                <span class="text-xs font-medium text-slate-800 mt-0.5 block" data-view-voting-result>Unanimous (7-0)</span>
            </div>
        </div>

        <!-- Signatories -->
        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-lg">
            <span class="text-3xs uppercase tracking-wider font-semibold text-slate-500 block mb-1">Presiding Officers & Signatories</span>
            <p class="text-xs text-slate-800 font-medium m-0 leading-relaxed" data-view-signatories>
                Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary), Vicente G. Cruz (Treasurer)
            </p>
        </div>

        <!-- Executive Summary -->
        <div class="space-y-1.5">
            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider m-0">Executive Summary & Abstract</h4>
            <div class="p-3.5 bg-primary-light/40 border border-primary-light rounded-lg text-xs text-slate-700 leading-relaxed" data-view-summary>
                Summary text...
            </div>
        </div>

        <!-- Full Legislative Text (WHEREAS & RESOLVED Provisions) -->
        <div class="space-y-2">
            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider m-0">Full Legislative Provisions</h4>
            <div class="p-4 bg-white border border-slate-200 rounded-lg text-xs text-slate-800 leading-relaxed max-h-72 overflow-y-auto space-y-3 font-serif" data-view-content>
                <!-- Hydrated HTML content goes here -->
            </div>
        </div>

        <!-- Secretariat Footer Info -->
        <div class="text-3xs text-slate-400 pt-2 border-t border-slate-100 flex items-center justify-between">
            <span>Recorded in BN1 HOA Official Gazette & Minutes Archive</span>
            <span>Attested by <span data-view-author class="font-semibold text-slate-600">Board Secretariat</span></span>
        </div>
    </div>

    <x-slot:footer>
        <div class="flex items-center justify-between w-full">
            <x-ui.button
                type="button"
                variant="outline"
                size="sm"
                icon="printer"
                onclick="window.print()"
            >
                Print Dossier
            </x-ui.button>
            <x-ui.button
                type="button"
                variant="neutral"
                size="sm"
                data-modal-close
            >
                Close Dossier
            </x-ui.button>
        </div>
    </x-slot:footer>
</x-ui.modal>
