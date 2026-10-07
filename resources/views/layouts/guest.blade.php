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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased font-sans">
    <div class="w-full max-w-screen-desktop mx-auto">
        <!-- Public Header Navigation -->
        <x-layout.guest-navbar />

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Public Footer -->
        <x-layout.footer />
    </div>

    <!-- Reusable Dynamic Toast Container -->
    <div class="toast-container fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none" data-toast-container>
        <x-commons.flash-messages />
    </div>

    @stack('scripts')
</body>

</html>