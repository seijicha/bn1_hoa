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
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS & JS Assets -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body x-data="layoutShell" x-on:keydown.escape="if (sidebarOpen) closeSidebar()" class="min-h-screen flex bg-slate-50 text-slate-800 antialiased font-sans overflow-x-hidden" data-layout="admin">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-primary focus:outline-2 focus:outline-primary">Skip to main content</a>
    <!-- Admin Sidebar Navigation -->
    <x-layout.admin-sidebar />

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 max-w-full" data-admin-main x-bind:inert="sidebarOpen && !desktop">
        <!-- Admin Top Navigation Bar -->
        <x-layout.admin-topbar />

        <!-- Main Page Content -->
        <main id="main-content" tabindex="-1" class="flex-1 w-full max-w-full px-4 sm:px-6 lg:px-8 py-4 min-w-0" data-admin-content>
            @yield('content')
        </main>

    </div>

    <!-- Shared session and browser notifications -->
    <x-commons.notifications />

    @livewireScriptConfig
    @stack('scripts')
</body>

</html>
