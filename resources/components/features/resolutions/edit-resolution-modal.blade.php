<x-ui.modal id="edit-resolution-modal" title="Edit Board Resolution" size="xl">
    <form action="" method="POST" id="edit-resolution-form" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="resolution_id" id="edit_resolution_id" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Resolution Title -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Official Resolution Title"
                    id="edit_resolution_title"
                    name="title"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Resolution Number -->
            <div>
                <x-ui.input
                    label="Resolution Number"
                    id="edit_resolution_number"
                    name="resolution_number"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Series Year -->
            <div>
                <x-ui.input
                    type="number"
                    label="Series Year"
                    id="edit_resolution_year"
                    name="series_year"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Category -->
            <div>
                <x-ui.select
                    label="Resolution Classification"
                    id="edit_resolution_category"
                    name="category"
                    required
                    wrapperClass="m-0"
                >
                    <option value="policy">Policy & House Rules</option>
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
                    id="edit_resolution_meeting_type"
                    name="meeting_type"
                    required
                    wrapperClass="m-0"
                >
                    <option value="regular_board">Regular Board Meeting</option>
                    <option value="special_board">Special Board Meeting</option>
                    <option value="general_assembly">General Assembly</option>
                </x-ui.select>
            </div>

            <!-- Status -->
            <div>
                <x-ui.select
                    label="Adoption Status"
                    id="edit_resolution_status"
                    name="status"
                    required
                    wrapperClass="m-0"
                >
                    <option value="approved">Approved & Enacted</option>
                    <option value="draft">Draft Formulation</option>
                    <option value="repealed">Repealed / Superseded</option>
                    <option value="archived">Archived Record</option>
                </x-ui.select>
            </div>

            <!-- Voting Result -->
            <div>
                <x-ui.input
                    label="Voting Tally / Result"
                    id="edit_resolution_voting_result"
                    name="voting_result"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Date Adopted -->
            <div>
                <x-ui.input
                    type="date"
                    label="Date Adopted by Board"
                    id="edit_resolution_adopted_at"
                    name="adopted_at"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Effective Date -->
            <div>
                <x-ui.input
                    type="date"
                    label="Effective Date"
                    id="edit_resolution_effective_date"
                    name="effective_date"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Signatories -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Signatories / Presiding Officers"
                    id="edit_resolution_signatories"
                    name="signatories"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Summary / Abstract -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Executive Summary & Whereas Abstract"
                    id="edit_resolution_summary"
                    name="summary"
                    required
                    rows="3"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Full Text / Provisions -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Full Resolution Text (WHEREAS & RESOLVED Provisions)"
                    id="edit_resolution_content"
                    name="content"
                    required
                    rows="8"
                    wrapperClass="m-0"
                />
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
                    form="edit-resolution-form"
                >
                    Update Resolution
                </x-ui.button>
            </div>
        </x-slot:footer>
    </form>
</x-ui.modal>
