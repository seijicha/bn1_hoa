<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 sm:py-16">
    <x-ui.card bodyClass="p-6 sm:p-8">
        <h1 class="m-0 mb-2 font-serif text-3xl font-bold text-slate-900">Resident Registration</h1>
        <p class="mb-6 max-w-2xl text-sm leading-relaxed text-slate-600">Register your account for HOA verification. Access becomes available after your residency details are approved.</p>
        @if ($errors->any())
            <x-ui.alert type="danger" title="Review your information" class="mb-6">Please correct the fields marked below and submit your registration again.</x-ui.alert>
        @endif
        <form id="registerForm" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            <fieldset class="m-0 min-w-0 border-0 p-0">
                <legend class="mb-4 text-base font-semibold text-slate-900">Personal information</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input id="reg_name" name="name" label="Full name" autocomplete="name" required wrapperClass="m-0" />
                    <x-ui.input id="reg_username" name="username" label="Username" autocomplete="username" minlength="3" maxlength="50" required wrapperClass="m-0" />
                    <x-ui.input id="reg_email" name="email" label="Email address" type="email" autocomplete="email" required wrapperClass="m-0" />
                    <x-ui.input id="reg_mobile" name="mobile_number" label="Mobile number" type="tel" autocomplete="tel" wrapperClass="m-0" />
                </div>
            </fieldset>
            <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-6">
                <legend class="mb-4 text-base font-semibold text-slate-900">Residency details</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input id="reg_house_no" name="house_no" label="House no. / Block and lot" autocomplete="address-line1" required wrapperClass="m-0" />
                    <x-ui.input id="reg_street_name" name="street_name" label="Street name" autocomplete="address-line2" required wrapperClass="m-0" />
                    <x-ui.select id="reg_residency_type" name="residency_type" label="Residency type" :value="old('residency_type', 'homeowner')" required wrapperClass="m-0"
                        :options="[['value' => 'homeowner', 'label' => 'Homeowner'], ['value' => 'tenant', 'label' => 'Tenant'], ['value' => 'dependent', 'label' => 'Dependent']]" />
                    <x-ui.date id="reg_move_in_date" name="move_in_date" label="Move-in date" />
                    <x-ui.input id="reg_emergency_contact_name" name="emergency_contact_name" label="Emergency contact person" wrapperClass="m-0" />
                    <x-ui.input id="reg_emergency_contact_phone" name="emergency_contact_phone" label="Emergency contact phone" type="tel" wrapperClass="m-0" />
                </div>
                <div class="mt-4">
                    <x-ui.input id="reg_proof" name="proof_of_residency" type="file" label="Proof of residency" accept=".jpg,.jpeg,.png,.pdf" helper="JPG, PNG or PDF, up to 5 MB." wrapperClass="m-0" />
                </div>
            </fieldset>
            <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-6">
                <legend class="mb-4 text-base font-semibold text-slate-900">Account security</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input id="reg_password" name="password" label="Password" type="password" :revealable="true" minlength="8" autocomplete="new-password" helper="Use at least 8 characters." required wrapperClass="m-0" />
                    <x-ui.input id="reg_password_confirmation" name="password_confirmation" label="Confirm password" type="password" :revealable="true" autocomplete="new-password" required wrapperClass="m-0" />
                </div>
            </fieldset>
            <x-ui.checkbox id="reg_agree" required>I declare that the information provided is accurate and that I am a bona fide resident or homeowner of Bagong Nayon 1.</x-ui.checkbox>
            <x-ui.button type="submit" id="submitRegisterBtn" class="w-full sm:w-auto">Submit Registration for Verification</x-ui.button>
        </form>
        <p class="mb-0 mt-6 border-t border-slate-200 pt-5 text-sm text-slate-600">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-primary underline underline-offset-4">Sign in</a></p>
    </x-ui.card>
</div>
