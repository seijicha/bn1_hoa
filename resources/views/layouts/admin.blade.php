<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin — Barangay Bagong Nayon 1 HOA')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- CSS & JS Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col font-sans antialiased">
    <!-- Admin Navigation Bar -->
    <nav class="sticky top-0 z-40 bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition duration-150">
                            <x-ui.icon name="shield-check" :size="22" />
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-900 tracking-tight leading-none group-hover:text-primary transition duration-150">
                                Bagong Nayon 1 HOA
                            </span>
                            <span class="text-xs font-semibold text-primary tracking-wider uppercase mt-1 leading-none">
                                Admin
                            </span>
                        </div>
                    </a>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center gap-1 ml-8 pl-8 border-l border-slate-200 text-sm font-medium">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-primary-light text-primary font-semibold flex items-center gap-1.5">
                            <x-ui.icon name="layout-dashboard" :size="15" />
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('public.landing') }}" target="_blank" class="px-3 py-1.5 rounded-lg text-slate-500 hover:text-primary hover:bg-slate-100 transition duration-150 flex items-center gap-1.5">
                            <x-ui.icon name="external-link" :size="15" />
                            <span>View Website</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Admin User Info & Logout -->
                <div class="flex items-center gap-3">
                    @auth
                        <!-- Admin Profile -->
                        <div class="hidden sm:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                            <div class="w-8 h-8 rounded-lg bg-primary-light text-primary flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="flex flex-col text-left">
                                <span class="font-semibold text-slate-800 leading-tight text-sm">{{ Auth::user()->name }}</span>
                                <span class="text-primary font-medium leading-tight text-xs">{{ Auth::user()->roleLabel() }}</span>
                            </div>
                        </div>

                        <!-- Logout Button -->
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button
                                type="submit"
                                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 border border-slate-200 hover:border-red-200 text-sm font-medium flex items-center gap-1.5 transition duration-150 cursor-pointer"
                                title="Sign out"
                            >
                                <x-ui.icon name="log-out" :size="15" />
                                <span>Sign Out</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        @if (session('success'))
            <x-ui.alert variant="success" class="mb-6">
                {{ session('success') }}
            </x-ui.alert>
        @endif

        @if (session('error'))
            <x-ui.alert variant="danger" class="mb-6">
                {{ session('error') }}
            </x-ui.alert>
        @endif

        @if (session('info'))
            <x-ui.alert variant="info" class="mb-6">
                {{ session('info') }}
            </x-ui.alert>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            <p class="m-0">&copy; {{ date('Y') }} Barangay Bagong Nayon 1 Homeowners Association Inc.</p>
        </div>
    </footer>

    <!-- Reusable Dynamic Toast Container -->
    <div class="toast-container fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none" data-toast-container></div>

    @stack('scripts')
</body>
</html>
