@props([
    'roles' => [],
])

<x-ui.modal id="edit-user-modal" title="Edit User Account" size="lg">
    <form action="" method="POST" id="edit-user-form" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Full Name -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Full Name"
                    id="edit_name"
                    name="name"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Username -->
            <div>
                <x-ui.input
                    label="Username"
                    id="edit_username"
                    name="username"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Email Address -->
            <div>
                <x-ui.input
                    label="Email Address"
                    type="email"
                    id="edit_email"
                    name="email"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Mobile Number -->
            <div>
                <x-ui.input
                    label="Mobile Number (PH)"
                    id="edit_mobile"
                    name="mobile_number"
                    wrapperClass="m-0"
                />
            </div>

            <!-- System Role -->
            <div>
                <x-ui.select
                    label="System Role"
                    id="edit_role"
                    name="role"
                    required
                    data-role-selector="edit"
                    wrapperClass="m-0"
                >
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}">{{ $r->display_name }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <!-- Resident-Specific Address & Residency Fields (2 Columns Max) -->
            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4" data-resident-fields="edit">
                <div>
                    <x-ui.select
                        label="Residency Type"
                        id="edit_residency_type"
                        name="residency_type"
                        wrapperClass="m-0"
                    >
                        <option value="homeowner">Homeowner</option>
                        <option value="tenant">Tenant</option>
                        <option value="dependent">Dependent</option>
                    </x-ui.select>
                </div>

                <div>
                    <x-ui.input
                        label="House / Lot No."
                        id="edit_house_no"
                        name="house_no"
                        wrapperClass="m-0"
                    />
                </div>

                <div class="sm:col-span-2">
                    <x-ui.input
                        label="Street Name"
                        id="edit_street_name"
                        name="street_name"
                        wrapperClass="m-0"
                    />
                </div>
            </div>

            <!-- New Password (1 Per Row, Optional) -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="New Password (Optional)"
                    type="password"
                    id="edit_password"
                    name="password"
                    placeholder="Leave blank to keep existing password"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Confirm New Password (1 Per Row, Optional) -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Confirm New Password"
                    type="password"
                    id="edit_password_confirmation"
                    name="password_confirmation"
                    placeholder="Repeat new password"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Status Toggle -->
            <div class="sm:col-span-2 pt-1">
                <x-ui.toggle
                    id="edit_is_active"
                    name="is_active"
                    value="1"
                    label="Account is active and allowed to log in"
                />
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
            <x-ui.button
                type="button"
                variant="subtle"
                data-modal-close
            >
                Cancel
            </x-ui.button>
            <x-ui.button
                type="submit"
                variant="primary"
            >
                Save Changes
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
