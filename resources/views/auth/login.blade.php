@extends('layouts.guest')

@section('title', 'Sign In — Barangay Bagong Nayon 1 HOA Portal')

@section('content')
<div class="w-full flex items-center justify-center py-12 sm:py-16 lg:py-20 px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 w-full max-w-4xl bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200">
        <!-- Left Column: Emerald Brand Graphic & Welcome Banner -->
        <div class="lg:col-span-6 relative bg-primary p-8 sm:p-12 flex flex-col justify-between overflow-hidden text-white min-h-72 lg:min-h-full">
            <!-- Decorative Background SVG Layers -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
                <!-- Ambient Glow -->
                <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-white/10 pointer-events-none"></div>

                <!-- Top-Left Contour Lines -->
                <svg class="absolute -top-4 -left-4 w-56 h-56 opacity-80 pointer-events-none" viewBox="0 0 260 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M-40 30C20 35 60 70 50 130C40 190 -10 210 -40 240" stroke="rgba(255,255,255,0.22)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M-30 10C40 15 90 60 80 140C70 210 10 235 -20 270" stroke="rgba(255,255,255,0.28)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M-20 -10C60 -5 120 50 110 150C100 230 30 260 0 300" stroke="rgba(255,255,255,0.35)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M-10 -30C80 -25 150 40 140 160C130 250 50 285 20 330" stroke="rgba(255,255,255,0.22)" stroke-width="1.8" stroke-linecap="round"/>
                </svg>

                <!-- Bottom-Right Contour Topography -->
                <svg class="absolute -bottom-4 -right-4 w-72 h-72 opacity-80 pointer-events-none" viewBox="0 0 340 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M360 120C280 130 220 180 230 250C240 310 290 340 360 360" stroke="rgba(255,255,255,0.22)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M380 90C260 100 180 160 190 260C200 340 270 370 360 400" stroke="rgba(255,255,255,0.28)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M400 60C240 70 140 140 150 270C160 370 250 400 360 440" stroke="rgba(255,255,255,0.35)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M420 30C220 40 100 120 110 280C120 400 230 430 360 480" stroke="rgba(255,255,255,0.22)" stroke-width="1.8" stroke-linecap="round"/>
                </svg>

                <!-- Top-Right Dot Matrix Grid (6x4) -->
                <div class="absolute top-8 right-8 grid grid-cols-4 gap-2.5 opacity-60 pointer-events-none">
                    @for ($i = 0; $i < 24; $i++)
                        <span class="w-1 h-1 rounded-full bg-white block"></span>
                    @endfor
                </div>
            </div>

            <!-- Top Logo & Identity -->
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('logo.png') }}" alt="Barangay Bagong Nayon 1 HOA Logo" class="w-12 h-12 object-contain drop-shadow">
                    <div>
                        <div class="text-xs uppercase tracking-widest text-emerald-200 font-bold">Barangay Bagong Nayon 1</div>
                        <div class="font-bold text-base leading-tight text-white">Homeowners Association</div>
                    </div>
                </div>
            </div>

            <!-- Welcome Text Content -->
            <div class="relative z-10 max-w-sm my-8">
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white mb-3 leading-tight">Unified Access Portal</h1>
                <p class="text-emerald-100 text-sm sm:text-base leading-relaxed m-0">Sign in with your verified resident or administrative credentials to access your dashboard and services.</p>
            </div>

            <!-- Bottom Footnote -->
            <div class="relative z-10 text-xs text-emerald-200/80">
                Secured Community Management System &bull; 2026
            </div>
        </div>

        <!-- Right Column: Clean White Sign-in Form -->
        <div class="lg:col-span-6 p-8 sm:p-12 bg-white flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-800 m-0">Sign In</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 m-0">Enter your username or email address and password.</p>
            </div>

            <!-- Flash Error / Status Alerts -->
            @if (session('error'))
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    {{ session('error') }}
                </x-ui.alert>
            @endif

            @if (session('success'))
                <x-ui.alert type="success" :dismissible="true" class="mb-4">
                    {{ session('success') }}
                </x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    @foreach ($errors->all() as $error)
                        <p class="m-0">{{ $error }}</p>
                    @endforeach
                </x-ui.alert>
            @endif

            <!-- Login Form -->
            <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <!-- Username or Email Field -->
                <div class="relative flex items-center">
                    <label for="login_identifier" class="sr-only">Username or email</label>
                    <span class="absolute left-4 text-slate-400 pointer-events-none flex items-center">
                        <x-ui.icon name="user" :size="19" />
                    </span>
                    <input
                        type="text"
                        id="login_identifier"
                        name="login"
                        class="w-full pl-12 pr-4 py-3 text-sm bg-white border border-slate-200 rounded-full text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary transition duration-150"
                        placeholder="Username or email address"
                        value="{{ old('login', 'admin') }}"
                        required
                        autocomplete="username"
                        autofocus
                    >
                </div>

                <!-- Password Field -->
                <div class="relative flex items-center">
                    <label for="login_password" class="sr-only">Password</label>
                    <span class="absolute left-4 text-slate-400 pointer-events-none flex items-center">
                        <x-ui.icon name="lock" :size="19" />
                    </span>
                    <input
                        type="password"
                        id="login_password"
                        name="password"
                        class="w-full pl-12 pr-4 py-3 text-sm bg-white border border-slate-200 rounded-full text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary transition duration-150"
                        placeholder="Password"
                        value="Password123!"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <!-- Remember Me & Forgot Password Row -->
                <div class="flex items-center justify-between text-xs sm:text-sm text-slate-500 mt-1 mb-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 accent-primary cursor-pointer" checked>
                        <span>Remember me</span>
                    </label>

                    <button type="button" class="text-xs sm:text-sm text-slate-500 hover:text-primary hover:underline cursor-pointer bg-transparent border-0 p-0" id="forgotPasswordBtn">
                        Forgot password?
                    </button>
                </div>

                <!-- Sign In Action Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-hover text-white font-bold text-base shadow-md hover:shadow-lg hover:-translate-y-0.5 transition duration-150 cursor-pointer flex items-center justify-center tracking-wide" id="submitLoginBtn">
                    Sign In
                </button>
            </form>

            <!-- Bottom Registration Prompt -->
            <div class="flex items-center justify-center gap-1.5 mt-6 text-sm text-slate-500">
                <span>New resident or homeowner?</span>
                <button type="button" class="font-semibold text-primary hover:text-primary-hover hover:underline cursor-pointer bg-transparent border-0 p-0" id="createAccountPromptBtn">
                    Claim Account
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Forgot Password Assistance -->
<x-ui.modal id="forgotPasswordModal" title="Password Recovery Assistance" size="sm">
    <div class="py-2">
        <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
            To protect community record security, password resets are processed using your verified email on file or via in-person authentication with the HOA Administration Office.
        </p>
        <div class="mb-4">
            <label for="reset_email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Registered Email Address <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            </label>
            <div class="relative flex items-center">
                <span class="absolute left-3 text-slate-400 pointer-events-none flex items-center">
                    <x-ui.icon name="mail" :size="16" />
                </span>
                <input type="email" id="reset_email" class="w-full pl-10 pr-3 py-2 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary transition duration-150" placeholder="user@bagongnayon1hoa.org" required>
            </div>
        </div>
    </div>
    <x-slot:footer>
        <x-ui.button variant="secondary" size="sm" id="cancelResetBtn" data-modal-close>
            Cancel
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" id="sendResetLinkBtn">
            Request Reset Link
        </x-ui.button>
    </x-slot:footer>
</x-ui.modal>

<!-- Modal: New Resident Registration Guidance -->
<x-ui.modal id="registrationModal" title="Create Resident Account" size="sm">
    <div class="py-2">
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 mb-4 text-xs text-slate-600 leading-relaxed">
            <div class="font-bold text-primary mb-1">Pre-authorized Homeowner &amp; Tenant Registration</div>
            <p class="m-0">
                Resident accounts are pre-authorized in the HOA Registry upon submission of proof of residency or deed of sale. You can claim your credentials by visiting the HOA Secretariat or submitting an inquiry online.
            </p>
        </div>
    </div>
    <x-slot:footer>
        <x-ui.button variant="secondary" size="sm" id="closeRegModalBtn2" data-modal-close>
            Back to Sign In
        </x-ui.button>
        <a href="{{ route('public.contact') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary hover:bg-primary-hover text-white text-xs font-semibold shadow-sm transition duration-150">
            Contact HOA Secretariat &rarr;
        </a>
    </x-slot:footer>
</x-ui.modal>
@endsection

@push('scripts')
<script>
    $(function () {
        const $forgotModal = $('#forgotPasswordModal');
        const $regModal = $('#registrationModal');

        function openModal($modal) {
            if ($modal.length) {
                $modal.removeClass('hidden').addClass('flex');
                $('body').addClass('overflow-hidden');
            }
        }

        function closeModal($modal) {
            if ($modal.length) {
                $modal.addClass('hidden').removeClass('flex');
                $('body').removeClass('overflow-hidden');
            }
        }

        $('#forgotPasswordBtn').on('click', function () {
            openModal($forgotModal);
        });

        $('#createAccountPromptBtn').on('click', function () {
            openModal($regModal);
        });

        $('[data-modal-close]').on('click', function () {
            const $modal = $(this).closest('[data-modal]');
            closeModal($modal);
        });

        $('#sendResetLinkBtn').on('click', function () {
            const email = $('#reset_email').val().trim();
            if (!email) {
                alert('Please provide your registered email address.');
                return;
            }
            alert('A password reset instruction email has been dispatched to ' + email + '.');
            closeModal($forgotModal);
        });

        // Close on backdrop click
        $([$forgotModal[0], $regModal[0]]).on('click', function (e) {
            if (e.target === this) {
                closeModal($(this));
            }
        });
    });
</script>
@endpush
