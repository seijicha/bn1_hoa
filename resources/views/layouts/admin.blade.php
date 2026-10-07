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
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS & JS Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen flex bg-slate-50 text-slate-800 antialiased font-sans" data-layout="admin">
    <!-- Admin Sidebar Navigation -->
    <x-layout.admin-sidebar />

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 transition-all duration-200" data-admin-main>
        <!-- Admin Top Navigation Bar -->
        <x-layout.admin-topbar />

        <!-- Flash Messages & Alerts -->
        <div class="w-full px-4 sm:px-6 lg:px-8 pt-3">
            <x-commons.flash-messages />
        </div>

        <!-- Main Page Content -->
        <main class="flex-1 w-full px-4 sm:px-6 lg:px-8 py-4" data-admin-content>
            @yield('content')
        </main>

    </div>

    <!-- Reusable Dynamic Toast Container -->
    <div class="toast-container fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"
        data-toast-container></div>

    @stack('scripts')
</body>

</html>