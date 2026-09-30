<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Console — Barangay Bagong Nayon 1 HOA')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex bg-slate-50 text-slate-800 antialiased font-sans" data-layout="admin">
    <!-- Sidebar -->
    <x-layout.sidebar />

    <!-- Admin Content Area -->
    <div class="flex-1 flex flex-col min-w-0 transition-all duration-200" data-portal-main>
        <!-- Top Navigation Bar -->
        <x-layout.navbar />

        <!-- Page Content -->
        <main class="flex-1 p-4 md:p-6 w-full max-w-full" data-portal-content>
            <div class="flex items-center justify-between mb-4">
                <x-ui.badge variant="primary" icon="shield">Staff & Board Console</x-ui.badge>
                <span class="text-sm text-slate-500">System Time: {{ now()->format('M d, Y h:i A') }}</span>
            </div>

            @include('components.flash-messages')
            @yield('content')
        </main>
    </div>

    <div class="toast-container fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none" data-toast-container></div>

    @stack('scripts')
</body>
</html>
