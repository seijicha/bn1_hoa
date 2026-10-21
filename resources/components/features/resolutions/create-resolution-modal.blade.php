<x-ui.modal id="create-resolution-modal" title="Draft Board Resolution" size="xl">
    <form action="{{ route('api.resolutions.store') }}" method="POST" id="create-resolution-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Resolution Title -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Official Resolution Title"
                    id="create_resolution_title"
                    name="title"
                    required
                    placeholder="e.g. Approval and Adoption of the FY 2026 Annual Operating Budget"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Resolution Number -->
            <div>
                <x-ui.input
                    label="Resolution Number (Auto-assigned if blank)"
                    id="create_resolution_number"
                    name="resolution_number"
                    placeholder="e.g. BR-2026-009"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Series Year -->
            <div>
                <x-ui.input
                    type="number"
                    label="Series Year"
                    id="create_resolution_year"
                    name="series_year"
                    value="{{ date('Y') }}"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Category -->
            <div>
                <x-ui.select
                    label="Resolution Classification"
                    id="create_resolution_category"
                    name="category"
                    required
                    wrapperClass="m-0"
                >
                    <option value="policy" selected>Policy & House Rules</option>
                    <option value="finance">Finance & Appropriations</option>
                    <option value="infrastructure">Infrastructure & Maintenance</option>
                    <option value="administrative">Administrative & Governance</option>
                    <option value="special">Special Directives</option>
                </x-ui.select>
            </div>

            <!-- Meeting Type -->
            <div>
                <x-ui.select
                    label="Governing Body / Meeting Type"
                    id="create_resolution_meeting_type"
                    name="meeting_type"
                    required
                    wrapperClass="m-0"
                >
                    <option value="regular_board" selected>Regular Board Meeting</option>
                    <option value="special_board">Special Board Meeting</option>
                    <option value="general_assembly">General Assembly</option>
                </x-ui.select>
            </div>

            <!-- Status -->
            <div>
                <x-ui.select
                    label="Adoption Status"
                    id="create_resolution_status"
                    name="status"
                    required
                    wrapperClass="m-0"
                >
                    <option value="approved" selected>Approved & Enacted</option>
                    <option value="draft">Draft Formulation</option>
                    <option value="repealed">Repealed / Superseded</option>
                    <option value="archived">Archived Record</option>
                </x-ui.select>
            </div>

            <!-- Voting Result -->
            <div>
                <x-ui.input
                    label="Voting Tally / Result"
                    id="create_resolution_voting_result"
                    name="voting_result"
                    value="Unanimous (7-0)"
                    placeholder="e.g. Unanimous (7-0) or Majority (6-1)"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Date Adopted -->
            <div>
                <x-ui.input
                    type="date"
                    label="Date Adopted by Board"
                    id="create_resolution_adopted_at"
                    name="adopted_at"
                    value="{{ date('Y-m-d') }}"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Effective Date -->
            <div>
                <x-ui.input
                    type="date"
                    label="Effective Date"
                    id="create_resolution_effective_date"
                    name="effective_date"
                    value="{{ date('Y-m-d') }}"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Signatories -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Signatories / Presiding Officers"
                    id="create_resolution_signatories"
                    name="signatories"
                    placeholder="e.g. Engr. Danilo S. Ramos (President), Atty. Carmela M. Santos (Secretary), Vicente G. Cruz (Treasurer)"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Summary / Abstract -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Executive Summary & Whereas Abstract"
                    id="create_resolution_summary"
                    name="summary"
                    required
                    rows="3"
                    placeholder="Briefly state the core objective and legal justification of this board resolution..."
                    wrapperClass="m-0"
                />
            </div>

            <!-- Full Text / Provisions -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Full Resolution Text (WHEREAS & RESOLVED Provisions)"
                    id="create_resolution_content"
                    name="content"
                    required
                    rows="8"
                    placeholder="<p class='mb-3'><strong>WHEREAS,</strong> ...</p>&#10;<p class='mb-0'><strong>NOW, THEREFORE, BE IT RESOLVED,</strong> ...</p>"
                    wrapperClass="m-0"
                />
                <p class="text-xs text-slate-400 mt-1 mb-0">
                    Supports HTML paragraph tags (&lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, &lt;li&gt;) for legislative formatting.
                </p>
            </div>
        </div>

        <x-slot:footer>
            <div class="flex items-center justify-end gap-3 w-full">
                <x-ui.button
                    type="button"
                    variant="neutral"
                    data-modal-close
                >
                    Cancel
                </x-ui.button>
                <x-ui.button
                    type="submit"
                    variant="primary"
                    icon="check"
                    form="create-resolution-form"
                >
                    Save Resolution
                </x-ui.button>
            </div>
        </x-slot:footer>
    </form>
</x-ui.modal>
