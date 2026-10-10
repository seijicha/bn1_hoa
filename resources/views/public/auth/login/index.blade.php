@extends('layouts.guest')

@section('title', 'Sign In — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6">
    <div class="w-full max-w-md">
        <!-- Card Container -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-7 sm:p-9">
            <!-- Header -->
            <div class="mb-6 text-center">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                    Resident Sign In
                </h1>
                <p class="text-sm text-slate-500 mt-1.5">
                    Enter your credentials to access the resident portal.
                </p>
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

            @if (session('info'))
                <x-ui.alert type="info" :dismissible="true" class="mb-4">
                    {{ session('info') }}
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
            <form id="loginForm" action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Username or Email Field -->
                <div>
                    <label for="login_identifier" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Username or Email Address
                    </label>
                    <input
                        type="text"
                        id="login_identifier"
                        name="login"
                        class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                        placeholder="e.g. juandelacruz or user@example.com"
                        value="{{ old('login') }}"
                        required
                        autocomplete="username"
                        autofocus
                    >
                </div>

                <!-- Password Field -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="login_password" class="block text-xs font-semibold text-slate-700">
                            Password
                        </label>
                        <button
                            type="button"
                            class="text-xs text-slate-500 hover:text-primary transition bg-transparent border-0 p-0 cursor-pointer"
                            id="forgotPasswordBtn"
                        >
                            Forgot password?
                        </button>
                    </div>
                    <div class="relative flex items-center">
                        <input
                            type="password"
                            id="login_password"
                            name="password"
                            class="w-full pl-3.5 pr-10 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >
                        <button
                            type="button"
                            class="absolute right-2.5 p-1 text-slate-400 hover:text-slate-600 focus:outline-none bg-transparent border-0 cursor-pointer inline-flex items-center justify-center transition duration-150"
                            id="toggleResidentPasswordBtn"
                            aria-label="Toggle password visibility"
                        >
                            <span id="residentEyeShow" class="inline-flex items-center">
                                <x-ui.icon name="eye" :size="16" />
                            </span>
                            <span id="residentEyeHide" class="hidden inline-flex items-center">
                                <x-ui.icon name="eye-off" :size="16" />
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs text-slate-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-slate-300 accent-primary cursor-pointer"
                        >
                        <span>Remember me on this device</span>
                    </label>
                </div>

                <!-- Sign In Action Button -->
                <button
                    type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-primary hover:bg-primary-hover text-white font-semibold text-sm shadow-sm transition duration-150 cursor-pointer text-center"
                    id="submitLoginBtn"
                >
                    Sign In
                </button>
            </form>

            <!-- Bottom Registration Prompt -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                <span>Don't have an account yet?</span>
                <a
                    href="{{ route('register') }}"
                    class="font-semibold text-primary hover:underline ml-1"
                    id="registerLink"
                >
                    Register here &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Forgot Password Assistance -->
<x-ui.modal id="forgotPasswordModal" title="Password Recovery Assistance" size="sm">
    <div class="py-2">
        <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
            To protect community record security, password resets are processed using your verified email on file or via in-person assistance with the HOA Administration Office.
        </p>
        <div class="mb-4">
            <label for="reset_email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Registered Email Address <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            </label>
            <input
                type="email"
                id="reset_email"
                class="w-full px-3.5 py-2 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary transition"
                placeholder="user@example.com"
                required
            >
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
@endsection

@push('scripts')
<script>
    $(function () {
        const $forgotModal = $('#forgotPasswordModal');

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

        $('#toggleResidentPasswordBtn').on('click', function () {
            const $pwd = $('#login_password');
            const isPassword = $pwd.attr('type') === 'password';
            $pwd.attr('type', isPassword ? 'text' : 'password');
            $('#residentEyeShow').toggleClass('hidden', isPassword);
            $('#residentEyeHide').toggleClass('hidden', !isPassword);
        });

        $('#forgotPasswordBtn').on('click', function () {
            openModal($forgotModal);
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

        $forgotModal.on('click', function (e) {
            if (e.target === this) {
                closeModal($(this));
            }
        });
    });
</script>
@endpush