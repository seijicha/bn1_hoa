@props(['prefix' => 'create', 'editing' => false])

<div class="space-y-6">
    <fieldset class="m-0 min-w-0 border-0 p-0">
        <legend class="mb-4 text-sm font-semibold text-slate-950">Account details</legend>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-user-name'" label="Full name" wire:model="form.fields.name" required wrapperClass="mb-0" autocomplete="name" />
            <x-ui.input :id="$prefix.'-user-username'" label="Username" wire:model="form.fields.username" wrapperClass="mb-0" autocomplete="username" />
            <x-ui.input :id="$prefix.'-user-email'" label="Email address" type="email" wire:model="form.fields.email" required wrapperClass="mb-0" autocomplete="email" />
            <x-ui.input :id="$prefix.'-user-mobile'" label="Mobile number" type="tel" wire:model="form.fields.mobile_number" helper="Use 09… or +639…" wrapperClass="mb-0" autocomplete="tel" />
            <x-ui.select :id="$prefix.'-user-role'" label="Account role" wire:model.live="form.fields.role" required wrapperClass="mb-0">
                <option value="admin">Administrator</option><option value="staff">HOA Staff</option><option value="guard">Security Guard</option><option value="resident">Resident</option>
            </x-ui.select>
            <div class="self-center"><x-ui.checkbox :id="$prefix.'-user-active'" label="Account is active" helper="Active accounts can sign in." wire:model="form.fields.is_active" /></div>
        </div>
    </fieldset>
    <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-5">
        <legend class="text-sm font-semibold text-slate-950">Residence and emergency contact</legend>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div x-data x-show="$wire.form.fields.role === 'resident'">
                <x-ui.select :id="$prefix.'-user-residency'" label="Residency type" wire:model="form.fields.residency_type" wrapperClass="mb-0">
                    <option value="">Not provided</option><option value="homeowner">Homeowner</option><option value="tenant">Tenant</option><option value="dependent">Dependent</option>
                </x-ui.select>
            </div>
            <x-ui.input :id="$prefix.'-user-house'" label="House / block and lot" wire:model="form.fields.house_no" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-user-street'" label="Street name" wire:model="form.fields.street_name" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-user-move-in'" label="Move-in date" type="date" wire:model="form.fields.move_in_date" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-user-emergency-name'" label="Emergency contact name" wire:model="form.fields.emergency_contact_name" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-user-emergency-phone'" label="Emergency contact phone" type="tel" wire:model="form.fields.emergency_contact_phone" wrapperClass="mb-0" />
        </div>
    </fieldset>
    <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-5">
        <legend class="text-sm font-semibold text-slate-950">{{ $editing ? 'Change password (optional)' : 'Set a password' }}</legend>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-user-password'" label="Password" type="password" wire:model="form.fields.password" :required="!$editing" helper="At least 8 characters. Leave blank to keep the current password when editing." revealable autocomplete="new-password" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-user-password-confirmation'" label="Confirm password" type="password" wire:model="form.fields.password_confirmation" :required="!$editing" revealable autocomplete="new-password" wrapperClass="mb-0" />
        </div>
    </fieldset>
</div>
