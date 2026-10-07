@props([
    'roles' => [],
])

<x-ui.modal id="create-user-modal" title="Add New User Account" size="lg">
    <form action="{{ route('admin.users.store') }}" method="POST" id="create-user-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Full Name -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Full Name"
                    id="create_name"
                    name="name"
                    required
                    placeholder="e.g. Juan Dela Cruz"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Username -->
            <div>
                <x-ui.input
                    label="Username"
                    id="create_username"
                    name="username"
                    placeholder="e.g. jdelacruz"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Email Address -->
            <div>
                <x-ui.input
                    label="Email Address"
                    type="email"
                    id="create_email"
                    name="email"
                    required
                    placeholder="e.g. juan@example.com"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Mobile Number -->
            <div>
                <x-ui.input
                    label="Mobile Number (PH)"
                    id="create_mobile"
                    name="mobile_number"
                    placeholder="09171234567"
                    wrapperClass="m-0"
                />
            </div>

            <!-- System Role -->
            <div>
                <x-ui.select
                    label="System Role"
                    id="create_role"
                    name="role"
                    required
                    data-role-selector="create"
                    wrapperClass="m-0"
                >
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" {{ $r->name === 'resident' ? 'selected' : '' }}>
                            {{ $r->display_name }}
                        </option>
                    @endforeach
                </x-ui.select>
            </div>

            <!-- Resident-Specific Address & Residency Fields (2 Columns Max) -->
            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4" data-resident-fields="create">
                <div>
                    <x-ui.select
                        label="Residency Type"
                        id="create_residency_type"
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
                        id="create_house_no"
                        name="house_no"
                        placeholder="e.g. 124"
                        wrapperClass="m-0"
                    />
                </div>

                <div class="sm:col-span-2">
                    <x-ui.input
                        label="Street Name"
                        id="create_street_name"
                        name="street_name"
                        placeholder="e.g. Sampaguita St."
                        wrapperClass="m-0"
                    />
                </div>
            </div>

            <!-- Password (1 Per Row, Required) -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Password"
                    type="password"
                    id="create_password"
                    name="password"
                    required
                    placeholder="Enter secure account password"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Confirm Password (1 Per Row, Required) -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Confirm Password"
                    type="password"
                    id="create_password_confirmation"
                    name="password_confirmation"
                    required
                    placeholder="Re-enter password to confirm"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Status Toggle -->
            <div class="sm:col-span-2 pt-1">
                <x-ui.toggle
                    id="create_is_active"
                    name="is_active"
                    value="1"
                    :checked="true"
                    label="Activate account immediately upon creation"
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
                Create Account
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
