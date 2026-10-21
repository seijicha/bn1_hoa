<x-ui.modal id="create-advisory-modal" title="Post Community Advisory" size="lg">
    <form action="{{ route('api.advisories.store') }}" method="POST" id="create-advisory-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Advisory Title -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Notice Title"
                    id="create_advisory_title"
                    name="title"
                    required
                    placeholder="e.g. Scheduled Water Service Interruption — Phases 3 and 4"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Category -->
            <div>
                <x-ui.select
                    label="Notice Category"
                    id="create_advisory_category"
                    name="category"
                    required
                    wrapperClass="m-0"
                >
                    <option value="emergency">Emergency Bulletin</option>
                    <option value="security">Security & Guardhouse</option>
                    <option value="maintenance">Maintenance & Utilities</option>
                    <option value="events">Community Event / Assembly</option>
                    <option value="general" selected>General Announcement</option>
                </x-ui.select>
            </div>

            <!-- Status -->
            <div>
                <x-ui.select
                    label="Publishing Status"
                    id="create_advisory_status"
                    name="status"
                    required
                    wrapperClass="m-0"
                >
                    <option value="published" selected>Published (Live Immediately)</option>
                    <option value="draft">Draft (Save for Review)</option>
                    <option value="archived">Archived</option>
                </x-ui.select>
            </div>

            <!-- Issuing Office -->
            <div>
                <x-ui.input
                    label="Issuing Committee / Office"
                    id="create_advisory_office"
                    name="issuing_office"
                    required
                    value="HOA Administration Office"
                    placeholder="e.g. HOA Utilities Committee"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Affected Areas -->
            <div>
                <x-ui.input
                    label="Target Coverage / Affected Areas"
                    id="create_advisory_affected"
                    name="affected_areas"
                    required
                    value="General Community"
                    placeholder="e.g. Phase 3 (Blocks 12–19) and Phase 4"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Schedule Details -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Schedule / Effective Period (Optional)"
                    id="create_advisory_schedule"
                    name="schedule_details"
                    placeholder="e.g. September 15, 2026, 10:00 PM – September 16, 2026, 5:00 AM"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Summary -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Brief Summary (Appears on cards & previews)"
                    id="create_advisory_summary"
                    name="summary"
                    required
                    rows="2"
                    placeholder="Provide a concise 1-2 sentence overview of the notice..."
                    wrapperClass="m-0"
                />
            </div>

            <!-- Full Content -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Detailed Notice Body / Instructions"
                    id="create_advisory_content"
                    name="content"
                    required
                    rows="5"
                    placeholder="Full announcement text, background, emergency hotlines, and guidelines..."
                    wrapperClass="m-0"
                />
            </div>

            <!-- Priority & Flags -->
            <div class="sm:col-span-2 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-6">
                <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700 select-none">
                    <input type="checkbox" name="is_pinned" value="1" id="create_advisory_pinned" class="rounded border-slate-300 text-primary focus:ring-primary h-4 w-4">
                    <span>Pin to Top of Portal</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-red-700 select-none">
                    <input type="checkbox" name="is_urgent" value="1" id="create_advisory_urgent" class="rounded border-red-300 text-red-600 focus:ring-red-500 h-4 w-4">
                    <span>Mark as Urgent Notice</span>
                </label>
            </div>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="primary" icon="send">
                Post Advisory
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
