@props(['prefix' => 'create', 'editing' => false])

<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="user" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Account details</h3>
                <p class="m-0 text-xs text-slate-500">Identity, contact information and portal role assignment.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-user-name'" label="Full name" wire:model="form.fields.name" required wrapperClass="m-0" autocomplete="name" />
            <x-ui.input :id="$prefix.'-user-username'" label="Username" wire:model="form.fields.username" wrapperClass="m-0" autocomplete="username" />
            <x-ui.input :id="$prefix.'-user-email'" label="Email address" type="email" wire:model="form.fields.email" required wrapperClass="m-0" autocomplete="email" />
            <x-ui.input :id="$prefix.'-user-mobile'" label="Mobile number" type="tel" wire:model="form.fields.mobile_number" helper="Use 09… or +639…" wrapperClass="m-0" autocomplete="tel" />
            <x-ui.select :id="$prefix.'-user-role'" label="Account role" wire:model.live="form.fields.role" required wrapperClass="m-0">
                <option value="admin">Administrator</option><option value="staff">HOA Staff</option><option value="resident">Resident</option>
            </x-ui.select>
            <div class="flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5 sm:mt-6">
                <x-ui.checkbox :id="$prefix.'-user-active'" label="Account is active" helper="Active accounts can sign in." wire:model="form.fields.is_active" />
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="map-pin" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Residence and emergency contact</h3>
                <p class="m-0 text-xs text-slate-500">Household address in Bagong Nayon 1 and emergency contact person.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div x-data x-show="$wire.form.fields.role === 'resident'">
                <x-ui.select :id="$prefix.'-user-residency'" label="Residency type" wire:model="form.fields.residency_type" wrapperClass="m-0">
                    <option value="">Not provided</option><option value="homeowner">Homeowner</option><option value="tenant">Tenant</option><option value="dependent">Dependent</option>
                </x-ui.select>
            </div>
            <x-ui.input :id="$prefix.'-user-house'" label="House / block and lot" wire:model="form.fields.house_no" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-user-street'" label="Street name" wire:model="form.fields.street_name" wrapperClass="m-0" />
            <x-ui.date :id="$prefix.'-user-move-in'" label="Move-in date" wire:model="form.fields.move_in_date" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-user-emergency-name'" label="Emergency contact name" wire:model="form.fields.emergency_contact_name" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-user-emergency-phone'" label="Emergency contact phone" type="tel" wire:model="form.fields.emergency_contact_phone" wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="key-round" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">{{ $editing ? 'Change password (optional)' : 'Set a password' }}</h3>
                <p class="m-0 text-xs text-slate-500">{{ $editing ? 'Leave both fields blank to keep the current password.' : 'Use at least 8 characters for the initial sign-in password.' }}</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input :id="$prefix.'-user-password'" label="Password" type="password" wire:model="form.fields.password" :required="!$editing" helper="At least 8 characters. Leave blank to keep the current password when editing." revealable autocomplete="new-password" wrapperClass="m-0" />
            <x-ui.input :id="$prefix.'-user-password-confirmation'" label="Confirm password" type="password" wire:model="form.fields.password_confirmation" :required="!$editing" revealable autocomplete="new-password" wrapperClass="m-0" />
        </div>
    </div>
</div>
