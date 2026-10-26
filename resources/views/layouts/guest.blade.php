<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Barangay Bagong Nayon 1 HOA Service Portal')</title>

    <!-- Google Fonts: Inter & DM Serif Display for classic editorial headings -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased font-sans">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-primary focus:outline-2 focus:outline-primary">Skip to main content</a>
    <div class="flex min-h-dvh w-full flex-col">
        <!-- Public Header Navigation -->
        <x-layout.guest-navbar />

        <!-- Main Content -->
        <main id="main-content" tabindex="-1" class="flex-1">
            @yield('content')
        </main>

        <!-- Public Footer -->
        <x-layout.footer />
    </div>

    <!-- Shared session and browser notifications -->
    <x-commons.notifications :skipFlash="request()->routeIs('login') ? ['success', 'error', 'info'] : (request()->routeIs('admin.login') ? ['error', 'info'] : [])" />

    @livewireScriptConfig
    @stack('scripts')
</body>

</html>
