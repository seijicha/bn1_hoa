<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Console Sign In — Barangay Bagong Nayon 1 HOA</title>

    <!-- Google Fonts: Inter & DM Serif Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50/50 flex items-center justify-center p-4 sm:p-6 antialiased font-sans">
    <div class="w-full max-w-md">
        <!-- Admin Login Card -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 p-7 sm:p-9">
            <!-- Header with Logo and Title -->
            <div class="text-center mb-6">
                <a href="{{ route('public.landing') }}"
                    class="inline-flex flex-col items-center gap-2 group mb-3 no-underline"
                    title="Return to Bagong Nayon 1 Community Site">
                    <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo"
                        class="h-16 w-auto object-contain transition duration-150 group-hover:scale-105">
                    <div class="flex flex-col items-center">
                        <span class="font-serif text-xl font-bold text-primary tracking-tight leading-tight">Bagong
                            Nayon 1</span>
                        <span class="text-xs text-slate-500 font-medium">Homeowners Association</span>
                    </div>
                </a>

                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-2">
                    Welcome!
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Enter your staff or administrator credentials to access the console.
                </p>
            </div>

            <!-- Error / Danger Alert -->
            @if (session('error'))
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    {{ session('error') }}
                </x-ui.alert>
            @elseif ($errors->any())
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    @if ($errors->count() === 1)
                        {{ $errors->first() }}
                    @else
                        <div class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <p class="m-0 text-xs">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </x-ui.alert>
            @endif

            <!-- Form -->
            <form id="adminLoginForm" action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Username or Email -->
                <div>
                    <label for="admin_login_identifier" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Username or Official Email
                    </label>
                    <input type="text" id="admin_login_identifier" name="login"
                        class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                        placeholder="e.g. admin or admin@bagongnayon1hoa.org" value="{{ old('login') }}" required
                        autocomplete="username" autofocus>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="admin_login_password" class="block text-xs font-semibold text-slate-700">
                            Password
                        </label>
                        <button type="button"
                            class="text-xs text-slate-500 hover:text-primary transition bg-transparent border-0 p-0 cursor-pointer"
                            id="adminForgotPasswordBtn">
                            Forgot password?
                        </button>
                    </div>
                    <div class="relative flex items-center">
                        <input type="password" id="admin_login_password" name="password"
                            class="w-full pl-3.5 pr-10 py-2.5 text-sm bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                            placeholder="Enter your security password" required autocomplete="current-password">
                        <button type="button"
                            class="absolute right-2.5 p-1 text-slate-400 hover:text-slate-600 focus:outline-none bg-transparent border-0 cursor-pointer inline-flex items-center justify-center transition duration-150"
                            id="toggleAdminPasswordBtn" aria-label="Toggle password visibility">
                            <span id="eyeIconShow" class="inline-flex items-center">
                                <x-ui.icon name="eye" :size="16" />
                            </span>
                            <span id="eyeIconHide" class="hidden inline-flex items-center">
                                <x-ui.icon name="eye-off" :size="16" />
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs text-slate-600">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-slate-300 accent-primary cursor-pointer">
                        <span>Remember me</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-primary hover:bg-primary-hover text-white font-semibold text-sm shadow-sm transition duration-150 cursor-pointer text-center"
                    id="submitAdminLoginBtn">
                    Sign In
                </button>
            </form>

            <!-- Bottom Navigation Links -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                <span>Having trouble signing in?</span>
                <button type="button"
                    class="font-semibold text-primary hover:underline ml-1 bg-transparent border-0 p-0 cursor-pointer"
                    id="adminContactHelpBtn">
                    Contact your administrator &rarr;
                </button>
            </div>
        </div>
    </div>

    <!-- Modal: Admin Password Recovery -->
    <x-ui.modal id="adminForgotModal" title="Administrator Credentials Assistance" size="sm">
        <div class="py-2">
            <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
                For security compliance, administrative password resets cannot be performed self-service. Please contact
                the HOA Secretariat or Systems Administrator directly.
            </p>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1.5">
                <div class="font-semibold text-slate-900">HOA Secretariat Office:</div>
                <div>Email: <a href="mailto:admin@bagongnayon1hoa.org"
                        class="text-primary hover:underline">admin@bagongnayon1hoa.org</a></div>
                <div>Hotline: (02) 8123 4567</div>
            </div>
        </div>
        <x-slot:footer>
            <x-ui.button variant="secondary" size="sm" id="closeAdminForgotBtn" data-modal-close>
                Close
            </x-ui.button>
        </x-slot:footer>
    </x-ui.modal>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof $ !== 'undefined') {
                const $adminForgotModal = $('#adminForgotModal');

                function openAdminModal($modal) {
                    if ($modal.length) {
                        $modal.removeClass('hidden').addClass('flex');
                        $('body').addClass('overflow-hidden');
                    }
                }

                function closeAdminModal($modal) {
                    if ($modal.length) {
                        $modal.addClass('hidden').removeClass('flex');
                        $('body').removeClass('overflow-hidden');
                    }
                }

                $('#toggleAdminPasswordBtn').on('click', function () {
                    const $pwd = $('#admin_login_password');
                    const isPassword = $pwd.attr('type') === 'password';
                    $pwd.attr('type', isPassword ? 'text' : 'password');
                    $('#eyeIconShow').toggleClass('hidden', isPassword);
                    $('#eyeIconHide').toggleClass('hidden', !isPassword);
                });

                $('#adminForgotPasswordBtn, #adminContactHelpBtn').on('click', function () {
                    openAdminModal($adminForgotModal);
                });

                $('[data-modal-close]').on('click', function () {
                    const $modal = $(this).closest('[data-modal]');
                    closeAdminModal($modal);
                });

                $adminForgotModal.on('click', function (e) {
                    if (e.target === this) {
                        closeAdminModal($(this));
                    }
                });
            }
        });
    </script>
</body>

</html>