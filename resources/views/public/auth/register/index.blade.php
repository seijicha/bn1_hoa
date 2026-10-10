@extends('layouts.guest')

@section('title', 'Resident Registration — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center py-12 px-4 sm:px-6">
    <div class="w-full max-w-xl">
        <!-- Card Container -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-7 sm:p-9">
            <!-- Header -->
            <div class="mb-6 text-center">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                    Resident Registration
                </h1>
                <p class="text-sm text-slate-500 mt-1.5 max-w-sm mx-auto">
                    Register your Bagong Nayon 1 household account to access HOA community services.
                </p>
            </div>

            <!-- Approval Notice -->
            <div class="mb-6 p-3.5 rounded-xl bg-amber-50/80 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                <div class="font-semibold text-amber-950 mb-0.5">Admin Approval &amp; Verification</div>
                <p class="m-0 text-amber-800">
                    To maintain neighborhood security, registrations are cross-referenced with the HOA master records before portal access is activated.
                </p>
            </div>

            <!-- Flash Error / Status Alerts -->
            @if (session('error'))
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    {{ session('error') }}
                </x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    <ul class="m-0 pl-4 list-disc space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-ui.alert>
            @endif

            <!-- Registration Form -->
            <form id="registerForm" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Section: Account Information -->
                <div class="space-y-3.5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-1.5 m-0">
                        Account Details
                    </h2>

                    <!-- Full Name Field -->
                    <div>
                        <label for="reg_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Full Name <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="reg_name"
                            name="name"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                            placeholder="Juan Dela Cruz"
                            value="{{ old('name') }}"
                            required
                            autofocus
                        >
                    </div>

                    <!-- Username & Mobile Number (2 columns) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="reg_username" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Desired Username <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="reg_username"
                                name="username"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="juandelacruz"
                                value="{{ old('username') }}"
                                required
                                autocomplete="username"
                            >
                        </div>

                        <div>
                            <label for="reg_mobile" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Mobile Number (PH)
                            </label>
                            <input
                                type="tel"
                                id="reg_mobile"
                                name="mobile_number"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="09171234567"
                                value="{{ old('mobile_number') }}"
                            >
                        </div>
                    </div>

                    <!-- Email Address Field -->
                    <div>
                        <label for="reg_email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Email Address <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="email"
                            id="reg_email"
                            name="email"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                            placeholder="juan@example.com"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >
                    </div>
                </div>

                <!-- Section: Property & Address Details -->
                <div class="space-y-3.5 pt-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-1.5 m-0">
                        Bagong Nayon 1 Address &amp; Residency
                    </h2>

                    <!-- House No & Residency Type (2 columns) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="reg_house_no" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                House No. / Block &amp; Lot <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="reg_house_no"
                                name="house_no"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="e.g. Blk 12 Lot 4 or House #124"
                                value="{{ old('house_no') }}"
                                required
                            >
                        </div>

                        <div>
                            <label for="reg_residency_type" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Residency Classification <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                            </label>
                            <select
                                id="reg_residency_type"
                                name="residency_type"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition cursor-pointer"
                                required
                            >
                                <option value="homeowner" {{ old('residency_type', 'homeowner') === 'homeowner' ? 'selected' : '' }}>Homeowner / Property Owner</option>
                                <option value="tenant" {{ old('residency_type') === 'tenant' ? 'selected' : '' }}>Tenant / Lessee</option>
                                <option value="dependent" {{ old('residency_type') === 'dependent' ? 'selected' : '' }}>Household Member / Dependent</option>
                            </select>
                        </div>
                    </div>

                    <!-- Street Name -->
                    <div>
                        <label for="reg_street_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Street Name in BN1 <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="reg_street_name"
                            name="street_name"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                            placeholder="e.g. Narra Street"
                            value="{{ old('street_name') }}"
                            required
                        >
                    </div>

                    <!-- Emergency Contact Person & Emergency Contact Phone (2 columns) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="reg_emergency_contact_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Emergency Contact Person <span class="text-slate-400 font-normal ml-1">(Optional)</span>
                            </label>
                            <input
                                type="text"
                                id="reg_emergency_contact_name"
                                name="emergency_contact_name"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="e.g. Luzviminda Dela Cruz"
                                value="{{ old('emergency_contact_name') }}"
                            >
                        </div>

                        <div>
                            <label for="reg_emergency_contact_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Emergency Contact Phone <span class="text-slate-400 font-normal ml-1">(Optional)</span>
                            </label>
                            <input
                                type="tel"
                                id="reg_emergency_contact_phone"
                                name="emergency_contact_phone"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="09171112233"
                                value="{{ old('emergency_contact_phone') }}"
                            >
                        </div>
                    </div>

                    <!-- Move-In / Occupancy Date -->
                    <div>
                        <label for="reg_move_in_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Move-In / Occupancy Date <span class="text-slate-400 font-normal ml-1">(Optional)</span>
                        </label>
                        <input
                            type="date"
                            id="reg_move_in_date"
                            name="move_in_date"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                            value="{{ old('move_in_date') }}"
                        >
                    </div>

                    <!-- Proof of Residency Document Upload (Optional) -->
                    <div>
                        <label for="reg_proof" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Proof of Residency Document <span class="text-slate-400 font-normal ml-1">(Optional, helps expedite approval)</span>
                        </label>
                        <input
                            type="file"
                            id="reg_proof"
                            name="proof_of_residency"
                            accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-lg text-slate-600 file:mr-3 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer"
                        >
                        <p class="text-xs text-slate-400 mt-1.5 m-0 leading-normal">
                            Accepted formats: JPG, PNG, PDF (Max: 5MB). e.g., Valid ID with BN1 address, Meralco/Water bill, or Barangay Certificate.
                        </p>
                    </div>
                </div>

                <!-- Section: Security -->
                <div class="space-y-3.5 pt-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-1.5 m-0">
                        Security
                    </h2>

                    <!-- Password & Confirm Password (2 columns) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="reg_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Password <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="password"
                                id="reg_password"
                                name="password"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="Min. 8 characters"
                                required
                                autocomplete="new-password"
                            >
                        </div>

                        <div>
                            <label for="reg_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Confirm Password <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="password"
                                id="reg_password_confirmation"
                                name="password_confirmation"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="Repeat password"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                    </div>
                </div>

                <!-- Agreement Checkbox -->
                <div class="flex items-start gap-2.5 text-xs text-slate-600 pt-2">
                    <input
                        type="checkbox"
                        id="reg_agree"
                        required
                        class="mt-0.5 w-4 h-4 rounded border-slate-300 accent-primary cursor-pointer shrink-0"
                    >
                    <label for="reg_agree" class="cursor-pointer select-none leading-relaxed">
                        I declare that the information provided is accurate and that I am a bona fide resident or homeowner of Bagong Nayon 1.
                    </label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-primary hover:bg-primary-hover text-white font-semibold text-sm shadow-sm transition duration-150 cursor-pointer text-center mt-2"
                    id="submitRegisterBtn"
                >
                    Submit Registration for Verification
                </button>
            </form>

            <!-- Bottom Sign In Link -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                <span>Already have an account?</span>
                <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline ml-1">
                    Sign in &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
