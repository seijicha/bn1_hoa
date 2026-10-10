@props([
    'roles' => [],
])

<x-ui.modal id="create-user-modal" title="Add New User Account" size="lg">
    <form action="{{ route('api.users.store') }}" method="POST" id="create-user-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Full Name -->
            <div class="sm:col-span-2">
                <x-ui.input label="Full Name" id="create_name" name="name" required placeholder="e.g. Juan Dela Cruz"
                    wrapperClass="m-0" />
            </div>

            <!-- Email Address -->
            <div>
                <x-ui.input label="Email Address" type="email" id="create_email" name="email" required
                    placeholder="e.g. juan@example.com" wrapperClass="m-0" />
            </div>

            <!-- Mobile Number -->
            <div>
                <x-ui.input label="Mobile Number (PH)" id="create_mobile" name="mobile_number" placeholder="09171234567"
                    wrapperClass="m-0" />
            </div>

            <!-- Username -->
            <div>
                <x-ui.input label="Username (Optional)" id="create_username" name="username"
                    placeholder="e.g. jdelacruz" wrapperClass="m-0" />
            </div>

            <!-- System Role -->
            <div>
                <x-ui.select label="System Role" id="create_role" name="role" required data-role-selector="create"
                    wrapperClass="m-0">
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" {{ $r->name === 'resident' ? 'selected' : '' }}>
                            {{ $r->display_name }}
                        </option>
                    @endforeach
                </x-ui.select>
            </div>

            <!-- Resident-Specific Address & Residency Fields -->
            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4" data-resident-fields="create">
                <div>
                    <x-ui.select label="Residency Classification" id="create_residency_type" name="residency_type"
                        wrapperClass="m-0">
                        <option value="homeowner">Homeowner / Property Owner</option>
                        <option value="tenant">Tenant / Lessee</option>
                        <option value="dependent">Household Member / Dependent</option>
                    </x-ui.select>
                </div>

                <div>
                    <x-ui.input label="House No. / Block & Lot" id="create_house_no" name="house_no"
                        placeholder="e.g. Blk 12 Lot 4 or House #124" wrapperClass="m-0" />
                </div>

                <div>
                    <x-ui.input label="Street Name in BN1" id="create_street_name" name="street_name"
                        placeholder="e.g. Narra Street" wrapperClass="m-0" />
                </div>

                <div>
                    <x-ui.input label="Emergency Contact Person" id="create_emergency_contact_name"
                        name="emergency_contact_name" placeholder="e.g. Luzviminda Dela Cruz" wrapperClass="m-0" />
                </div>

                <div>
                    <x-ui.input label="Emergency Contact Phone" id="create_emergency_contact_phone"
                        name="emergency_contact_phone" placeholder="09171112233" wrapperClass="m-0" />
                </div>

                <div>
                    <x-ui.input label="Move-In / Occupancy Date" type="date" id="create_move_in_date"
                        name="move_in_date" wrapperClass="m-0" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <x-ui.input label="Account Password" type="password" id="create_password" name="password" required
                    placeholder="Enter password (min. 8 chars)" wrapperClass="m-0" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-ui.input label="Confirm Password" type="password" id="create_password_confirmation"
                    name="password_confirmation" required placeholder="Re-enter account password" wrapperClass="m-0" />
            </div>

            <!-- Toggles / Flags -->
            <div class="sm:col-span-2 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-6">
                <x-ui.toggle id="create_is_active" name="is_active" value="1" :checked="true" label="Status" />
            </div>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="primary" icon="user-plus">
                Create Account
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>