@props(['prefix' => 'create', 'editing' => false])

<div class="space-y-6">
    <fieldset class="m-0 min-w-0 border-0 p-0">
        <legend class="mb-4 text-sm font-semibold text-slate-950">Resident account</legend>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-resident-name'" label="Full name" wire:model="form.fields.name" autocomplete="name" required wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-username'" label="Username (optional)" wire:model="form.fields.username" autocomplete="username" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-email'" label="Email address" type="email" wire:model="form.fields.email" autocomplete="email" required wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-mobile'" label="Mobile number (PH)" type="tel" wire:model="form.fields.mobile_number" autocomplete="tel" helper="Use 09… or +639…" wrapperClass="mb-0" />
        </div>
    </fieldset>
    <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-5">
        <legend class="text-sm font-semibold text-slate-950">Residence and household</legend>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.select :id="$prefix.'-resident-type'" label="Residency classification" wire:model="form.fields.residency_type" required wrapperClass="mb-0">
                <option value="homeowner">Homeowner</option><option value="tenant">Tenant</option><option value="dependent">Dependent</option>
            </x-ui.select>
            <x-ui.input :id="$prefix.'-resident-house'" label="House / block and lot" wire:model="form.fields.house_no" required wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-street'" label="Street name in BN1" wire:model="form.fields.street_name" required wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-move-in'" label="Move-in date" type="date" wire:model="form.fields.move_in_date" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-emergency-name'" label="Emergency contact name" wire:model="form.fields.emergency_contact_name" wrapperClass="mb-0" />
            <x-ui.input :id="$prefix.'-resident-emergency-phone'" label="Emergency contact phone" type="tel" wire:model="form.fields.emergency_contact_phone" wrapperClass="mb-0" />
        </div>
    </fieldset>
    <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-5">
        <legend class="text-sm font-semibold text-slate-950">Account access</legend>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-resident-password'" :label="$editing ? 'Change password (optional)' : 'Account password'" type="password" wire:model="form.fields.password" :required="!$editing" :helper="$editing ? 'Leave blank to keep the current password.' : 'Use at least 8 characters.'" revealable autocomplete="new-password" wrapperClass="mb-0" />
            @if (!$editing)
                <x-ui.input :id="$prefix.'-resident-password-confirmation'" label="Confirm password" type="password" wire:model="form.fields.password_confirmation" required revealable autocomplete="new-password" wrapperClass="mb-0" />
            @endif
            <x-ui.checkbox :id="$prefix.'-resident-active'" label="Account is active" helper="Active residents can sign in." wire:model="form.fields.is_active" />
            <x-ui.checkbox :id="$prefix.'-resident-verified'" label="Mark account as verified" helper="Application reviews are recorded in Account Verifications." wire:model="form.fields.is_verified" />
        </div>
    </fieldset>
</div>
