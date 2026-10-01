<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login &bull; Barangay Bagong Nayon 1 HOA</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap"
        rel="stylesheet">

    <!-- CSS Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-full flex flex-col justify-between font-sans antialiased text-slate-800 selection:bg-primary selection:text-white relative bg-slate-950">
    <!-- Video Background with Dark Overlay -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0" aria-hidden="true">
        <video autoplay muted loop playsinline class="w-full h-full object-cover">
            <source src="{{ asset('hero.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-slate-950/75 backdrop-blur-xs"></div>
    </div>

    <!-- Main Authentication Container -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
        <x-ui.card class="w-full max-w-md shadow-2xl p-2 sm:p-4 bg-white border-slate-200">
            <!-- Brand Logo & Big Bold Header -->
            <div class="text-center mb-6 pt-2">
                <img src="{{ asset('logo.png') }}" alt="Barangay Bagong Nayon 1 HOA Official Seal"
                    class="w-20 h-20 mx-auto mb-3.5 drop-shadow-md">
                <h1 class="text-3xl sm:text-4xl font-extrabold font-serif text-slate-900 tracking-tight m-0">
                    Admin Portal
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 m-0 font-medium">
                    Barangay Bagong Nayon 1 HOA
                </p>
            </div>


            <!-- Flash & Error Alerts via UI Alert Component -->
            @if (session('error'))
                <x-ui.alert type="danger" :dismissible="true">
                    {{ session('error') }}
                </x-ui.alert>
            @endif

            @if (session('info'))
                <x-ui.alert type="info" :dismissible="true">
                    {{ session('info') }}
                </x-ui.alert>
            @endif

            @if (session('success'))
                <x-ui.alert type="success" :dismissible="true">
                    {{ session('success') }}
                </x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert type="danger" :dismissible="true">
                    @foreach ($errors->all() as $error)
                        <p class="m-0">{{ $error }}</p>
                    @endforeach
                </x-ui.alert>
            @endif

            <!-- Simple Login Form via Reusable UI Components -->
            <form action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col" id="adminLoginForm">
                @csrf

                <!-- Username or Email Input -->
                <x-ui.input label="Username or Email" name="login" id="admin_login" type="text" icon="user"
                    placeholder="Enter username or email" :value="old('login')" required
                    autocomplete="username" autofocus />

                <!-- Password Input -->
                <x-ui.input label="Password" name="password" id="admin_password" type="password" icon="lock"
                    placeholder="••••••••••••" required autocomplete="current-password" />


                <!-- Remember Me Row -->
                <div class="flex items-center justify-between text-xs sm:text-sm text-slate-600 mb-6">
                    <x-ui.checkbox name="remember" :checked="old('remember', true)">
                        Remember me
                    </x-ui.checkbox>
                </div>

                <!-- Submit Button via UI Button Component -->
                <x-ui.button type="submit" variant="primary" size="lg" icon="arrow-right" iconPosition="right"
                    class="w-full justify-center" id="adminSubmitBtn">
                    Sign In
                </x-ui.button>
            </form>
        </x-ui.card>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 w-full max-w-7xl mx-auto px-4 py-4 text-center text-xs text-slate-400">
        <p class="m-0">&copy; {{ date('Y') }} Barangay Bagong Nayon 1 Homeowners Association Inc. &bull; Administrative
            Console</p>
    </footer>
</body>

</html>