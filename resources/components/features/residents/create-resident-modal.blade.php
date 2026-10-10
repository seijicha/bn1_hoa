<x-ui.modal id="create-resident-modal" title="Register Resident / Homeowner" size="lg">
    <form action="{{ route('api.residents.store') }}" method="POST" id="create-resident-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Full Name -->
            <div class="sm:col-span-2">
                <x-ui.input label="Full Name" id="create_resident_name" name="name" required
                    placeholder="e.g. Juan Dela Cruz" wrapperClass="m-0" />
            </div>

            <!-- Email Address -->
            <div>
                <x-ui.input label="Email Address" type="email" id="create_resident_email" name="email" required
                    placeholder="e.g. juan@example.com" wrapperClass="m-0" />
            </div>

            <!-- Mobile Number -->
            <div>
                <x-ui.input label="Mobile Number (PH)" id="create_resident_mobile" name="mobile_number"
                    placeholder="09171234567" wrapperClass="m-0" />
            </div>

            <!-- Username -->
            <div>
                <x-ui.input label="Username (Optional)" id="create_resident_username" name="username"
                    placeholder="e.g. jdelacruz" wrapperClass="m-0" />
            </div>

            <!-- Residency Classification -->
            <div>
                <x-ui.select label="Residency Classification" id="create_residency_type" name="residency_type" required
                    wrapperClass="m-0">
                    <option value="homeowner">Homeowner / Property Owner</option>
                    <option value="tenant">Tenant / Lessee</option>
                    <option value="dependent">Household Member / Dependent</option>
                </x-ui.select>
            </div>

            <!-- House / Block & Lot -->
            <div>
                <x-ui.input label="House No. / Block & Lot" id="create_resident_house_no" name="house_no" required
                    placeholder="e.g. Blk 12 Lot 4 or House #124" wrapperClass="m-0" />
            </div>

            <!-- Street Name -->
            <div>
                <x-ui.input label="Street Name in BN1" id="create_resident_street_name" name="street_name" required
                    placeholder="e.g. Narra Street" wrapperClass="m-0" />
            </div>

            <!-- Emergency Contact Person -->
            <div>
                <x-ui.input label="Emergency Contact Person" id="create_resident_emergency_name"
                    name="emergency_contact_name" placeholder="e.g. Luzviminda Dela Cruz" wrapperClass="m-0" />
            </div>

            <!-- Emergency Contact Mobile -->
            <div>
                <x-ui.input label="Emergency Contact Phone" id="create_resident_emergency_phone"
                    name="emergency_contact_phone" placeholder="09171112233" wrapperClass="m-0" />
            </div>

            <!-- Move-In / Registration Date -->
            <div class="sm:col-span-2">
                <x-ui.input label="Move-In / Occupancy Date" type="date" id="create_resident_move_in_date"
                    name="move_in_date" wrapperClass="m-0" />
            </div>

            <!-- Account Password -->
            <div>
                <x-ui.input label="Account Password" type="password" id="create_resident_password" name="password"
                    required placeholder="Enter password (min. 8 chars)" wrapperClass="m-0" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-ui.input label="Confirm Password" type="password" id="create_resident_password_confirmation"
                    name="password_confirmation" required placeholder="Re-enter account password" wrapperClass="m-0" />
            </div>

            <!-- Toggles / Flags -->
            <div class="sm:col-span-2 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-6">
                <x-ui.toggle name="is_active" value="1" :checked="true" label="Status" id="create_resident_is_active" />

                <x-ui.toggle name="is_verified" value="1" :checked="true" label="Mark as Verified Resident"
                    id="create_resident_is_verified" />
            </div>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="primary" icon="user-plus">
                Register Resident
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>