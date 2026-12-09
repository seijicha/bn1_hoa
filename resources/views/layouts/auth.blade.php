<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-clip">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Sign In — Barangay Bagong Nayon 1 HOA')</title>

    <!-- Google Fonts: Inter, DM Serif Display & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="relative min-h-dvh w-full overflow-x-clip bg-slate-100 text-slate-800 antialiased font-sans flex flex-col justify-between items-center py-6 sm:py-12 px-4 sm:px-6 lg:px-8 selection:bg-primary-light selection:text-primary">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-full max-w-[600px] h-[300px] bg-primary/5 rounded-full blur-3xl"></div>
    </div>

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-primary focus:outline-2 focus:outline-primary shadow-lg">Skip to main content</a>

    <!-- Standalone Authentication Container (No Shell / No Top Bar) -->
    <main id="main-content" tabindex="-1" class="w-full flex-1 flex flex-col justify-center items-center relative z-10">
        @yield('content')
    </main>

    <footer class="mt-6 sm:mt-8 w-full max-w-md px-2 text-center text-xs leading-relaxed text-slate-500 relative z-10">
        <p class="m-0">&copy; {{ date('Y') }} Barangay Bagong Nayon 1 Homeowners Association. All rights reserved.</p>
    </footer>

    <!-- Shared session and browser notifications -->
    <x-commons.notifications :skipFlash="['error', 'info']" />

    @livewireScriptConfig
    @stack('scripts')
</body>

</html>
