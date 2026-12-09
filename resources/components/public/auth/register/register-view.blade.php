@php
    $initialStep = 1;
    if ($errors->any()) {
        if ($errors->hasAny(['name', 'username', 'email', 'mobile_number'])) {
            $initialStep = 1;
        } elseif ($errors->hasAny(['house_no', 'street_name', 'residency_type', 'move_in_date', 'emergency_contact_name', 'emergency_contact_phone', 'proof_of_residency'])) {
            $initialStep = 2;
        } elseif ($errors->hasAny(['password', 'password_confirmation'])) {
            $initialStep = 3;
        }
    }

    $steps = [
        1 => ['title' => 'Personal info', 'subtitle' => 'Name & contact'],
        2 => ['title' => 'Residency details', 'subtitle' => 'Address & proof'],
        3 => ['title' => 'Account security', 'subtitle' => 'Password & confirm'],
    ];
@endphp

<div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 sm:py-16" x-data="publicRegister(@js($initialStep))">
    <x-ui.card bodyClass="p-6 sm:p-8 lg:p-9">
        <div class="mb-6">
            <h1 class="m-0 mb-2 font-serif text-3xl font-bold text-slate-900">Resident Registration</h1>
            <p class="m-0 text-sm leading-relaxed text-slate-600">Register your account for HOA verification. Access becomes available after your residency details are approved.</p>
        </div>

        @if (session('info'))
            <x-ui.alert type="info" class="mb-6">{{ session('info') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert type="danger" title="Review your information" class="mb-6">Please correct the fields marked below and submit your registration again.</x-ui.alert>
        @endif

        <!-- 3-Step Interactive Progress Stepper -->
        <nav aria-label="Registration steps" class="mb-7 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 sm:p-4" data-registration-stepper>
            <ol class="m-0 grid list-none grid-cols-3 gap-2 p-0 sm:gap-4">
                @foreach ($steps as $stepNum => $stepMeta)
                    <li class="min-w-0">
                        <button
                            type="button"
                            x-on:click="goToStep({{ $stepNum }})"
                            x-bind:aria-current="step === {{ $stepNum }} ? 'step' : null"
                            class="group flex w-full items-center gap-2.5 rounded-lg border-0 bg-transparent p-1.5 text-left transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            data-step-trigger="{{ $stepNum }}"
                        >
                            <span
                                x-bind:class="{
                                    'bg-primary text-white ring-4 ring-primary-light': step === {{ $stepNum }},
                                    'bg-primary text-white': step > {{ $stepNum }},
                                    'bg-white text-slate-500 border border-slate-300 group-hover:border-slate-400': step < {{ $stepNum }}
                                }"
                                class="flex size-7 shrink-0 items-center justify-center rounded-full text-xs font-bold transition-all duration-150"
                            >
                                <span x-show="step <= {{ $stepNum }}">{{ $stepNum }}</span>
                                <span x-show="step > {{ $stepNum }}" x-cloak class="inline-flex items-center justify-center">
                                    <x-ui.icon name="check" :size="14" />
                                </span>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span
                                    x-bind:class="step === {{ $stepNum }} ? 'text-slate-900 font-bold' : (step > {{ $stepNum }} ? 'text-primary font-semibold' : 'text-slate-600 font-medium')"
                                    class="block truncate text-xs sm:text-sm leading-snug"
                                >
                                    {{ $stepMeta['title'] }}
                                </span>
                                <span class="hidden truncate text-xs text-slate-500 sm:block">
                                    {{ $stepMeta['subtitle'] }}
                                </span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </nav>

        <form id="registerForm" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data" x-on:submit="handleSubmit($event)" class="flex flex-col gap-6">
            @csrf

            <!-- Step 1: Personal Information -->
            <div x-show="step === 1" data-register-step="1" class="flex flex-col gap-5">
                <div class="border-b border-slate-200/80 pb-3">
                    <h2 class="m-0 text-base font-bold text-slate-900">Step 1: Personal information</h2>
                    <p class="m-0 mt-1 text-xs sm:text-sm text-slate-600">Provide your legal name, preferred portal username, and active contact details.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 items-start">
                    <x-ui.input id="reg_name" name="name" label="Full name" placeholder="e.g. Maria Clara Santos" autocomplete="name" required wrapperClass="m-0" />
                    <x-ui.input id="reg_username" name="username" label="Username" placeholder="e.g. mariasantos" autocomplete="username" minlength="3" maxlength="50" required wrapperClass="m-0" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2 items-start">
                    <x-ui.input id="reg_email" name="email" label="Personal email address" type="email"
                        placeholder="e.g. maria.santos@gmail.com"
                        helper="Required for account verification notices, facility booking receipts, advisories, and password resets."
                        autocomplete="email" required wrapperClass="m-0" />
                    <x-ui.input id="reg_mobile" name="mobile_number" label="Mobile number" type="tel" placeholder="e.g. 0917 123 4567" autocomplete="tel" wrapperClass="m-0" />
                </div>
            </div>

            <!-- Step 2: Residency Details -->
            <div x-show="step === 2" x-cloak data-register-step="2" class="flex flex-col gap-5">
                <div class="border-b border-slate-200/80 pb-3">
                    <h2 class="m-0 text-base font-bold text-slate-900">Step 2: Residency details</h2>
                    <p class="m-0 mt-1 text-xs sm:text-sm text-slate-600">Enter your Bagong Nayon 1 household address and upload a valid proof of residency.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 items-start">
                    <x-ui.input id="reg_house_no" name="house_no" label="House no. / Block and lot" placeholder="e.g. Blk 4 Lot 12 or #85" autocomplete="address-line1" required wrapperClass="m-0" />
                    <x-ui.input id="reg_street_name" name="street_name" label="Street name" placeholder="e.g. Sampaguita St." autocomplete="address-line2" required wrapperClass="m-0" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2 items-start">
                    <x-ui.select id="reg_residency_type" name="residency_type" label="Residency type" :value="old('residency_type', 'homeowner')" required wrapperClass="m-0"
                        :options="[['value' => 'homeowner', 'label' => 'Homeowner'], ['value' => 'tenant', 'label' => 'Tenant'], ['value' => 'dependent', 'label' => 'Dependent']]" />
                    <x-ui.date id="reg_move_in_date" name="move_in_date" label="Move-in date" wrapperClass="m-0" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2 items-start">
                    <x-ui.input id="reg_emergency_contact_name" name="emergency_contact_name" label="Emergency contact person" placeholder="e.g. Pedro Santos" wrapperClass="m-0" />
                    <x-ui.input id="reg_emergency_contact_phone" name="emergency_contact_phone" label="Emergency contact phone" type="tel" placeholder="e.g. 0917 111 2233" wrapperClass="m-0" />
                </div>

                <x-ui.input id="reg_proof" name="proof_of_residency" type="file" label="Proof of residency" accept=".jpg,.jpeg,.png,.pdf" helper="JPG, PNG or PDF, up to 5 MB." wrapperClass="m-0" />
            </div>

            <!-- Step 3: Account Security -->
            <div x-show="step === 3" x-cloak data-register-step="3" class="flex flex-col gap-5">
                <div class="border-b border-slate-200/80 pb-3">
                    <h2 class="m-0 text-base font-bold text-slate-900">Step 3: Account security</h2>
                    <p class="m-0 mt-1 text-xs sm:text-sm text-slate-600">Set a strong password and confirm your residency declaration to submit for verification.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 items-start">
                    <x-ui.input id="reg_password" name="password" label="Password" type="password" :revealable="true" minlength="8" autocomplete="new-password" helper="Use at least 8 characters." required wrapperClass="m-0" />
                    <x-ui.input id="reg_password_confirmation" name="password_confirmation" label="Confirm password" type="password" :revealable="true" autocomplete="new-password" required wrapperClass="m-0" />
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <x-ui.checkbox id="reg_agree" required>I declare that the information provided is accurate and that I am a bona fide resident or homeowner of Bagong Nayon 1.</x-ui.checkbox>
                </div>
            </div>

            <!-- Step Navigation Actions -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5">
                <div>
                    <x-ui.button type="button" variant="outline" icon="arrow-left" x-show="step > 1" x-cloak x-on:click="prevStep()" data-register-prev>
                        Previous step
                    </x-ui.button>
                    <span x-show="step === 1" class="text-xs font-medium text-slate-500">Step 1 of 3</span>
                </div>

                <div class="flex items-center gap-3">
                    <x-ui.button type="button" icon="arrow-right" iconPosition="right" x-show="step < 3" x-on:click="nextStep()" data-register-next>
                        Continue
                    </x-ui.button>
                    <x-ui.button type="submit" id="submitRegisterBtn" icon="check-circle" x-show="step === 3" x-cloak>
                        Submit Registration for Verification
                    </x-ui.button>
                </div>
            </div>
        </form>

        <p class="mb-0 mt-6 border-t border-slate-200 pt-5 text-sm text-slate-600">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-primary">Sign in</a></p>
    </x-ui.card>
</div>
