@props(['prefix' => 'create', 'editing' => false])

<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="user" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Resident account</h3>
                <p class="m-0 text-xs text-slate-500">Personal identity and contact details for the resident.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-resident-name'" label="Full name" wire:model="form.fields.name" autocomplete="name" required wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-resident-username'" label="Username (optional)" wire:model="form.fields.username" autocomplete="username" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-resident-email'" label="Email address" type="email" wire:model="form.fields.email" autocomplete="email" required wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-resident-mobile'" label="Mobile number (PH)" type="tel" wire:model="form.fields.mobile_number" autocomplete="tel" helper="Use 09… or +639…" wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="map-pin" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Residence and household</h3>
                <p class="m-0 text-xs text-slate-500">Classification, Bagong Nayon 1 address, move-in date and emergency contact.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.select :id="$prefix.'-resident-type'" label="Residency classification" wire:model="form.fields.residency_type" required wrapperClass="m-0">
                <option value="homeowner">Homeowner</option><option value="tenant">Tenant</option><option value="dependent">Dependent</option>
            </x-ui.select>
            <x-ui.input :id="$prefix.'-resident-house'" label="House / block and lot" wire:model="form.fields.house_no" required wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-resident-street'" label="Street name in BN1" wire:model="form.fields.street_name" required wrapperClass="m-0" />
            <x-ui.date :id="$prefix.'-resident-move-in'" label="Move-in date" wire:model="form.fields.move_in_date" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-resident-emergency-name'" label="Emergency contact name" wire:model="form.fields.emergency_contact_name" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-resident-emergency-phone'" label="Emergency contact phone" type="tel" wire:model="form.fields.emergency_contact_phone" wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="key-round" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Account access</h3>
                <p class="m-0 text-xs text-slate-500">Portal credentials, sign-in status and verification standing.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="{{ $editing ? 'sm:col-span-2' : '' }}">
                <x-ui.input :id="$prefix.'-resident-password'" :label="$editing ? 'Change password (optional)' : 'Account password'" type="password" wire:model="form.fields.password" :required="!$editing" :helper="$editing ? 'Leave blank to keep the current password.' : 'Use at least 8 characters.'" revealable autocomplete="new-password" wrapperClass="m-0" />
            </div>
            @if (!$editing)
                <x-ui.input :id="$prefix.'-resident-password-confirmation'" label="Confirm password" type="password" wire:model="form.fields.password_confirmation" required revealable autocomplete="new-password" wrapperClass="m-0" />
            @endif
            <div class="flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                <x-ui.checkbox :id="$prefix.'-resident-active'" label="Account is active" helper="Active residents can sign in." wire:model="form.fields.is_active" />
            </div>
            <div class="flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                <x-ui.checkbox :id="$prefix.'-resident-verified'" label="Mark account as verified" helper="Application reviews are recorded in Account Verifications." wire:model="form.fields.is_verified" />
            </div>
        </div>
    </div>
</div>
