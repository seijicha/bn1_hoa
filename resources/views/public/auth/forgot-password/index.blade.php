@extends('layouts.guest')

@section('title', 'Forgot Password — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="mx-auto max-w-lg px-4 py-12 sm:px-6 sm:py-16">
    <x-ui.card bodyClass="p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="m-0 mb-2 font-serif text-3xl font-bold text-slate-900">Reset your password</h1>
            <p class="m-0 text-sm leading-relaxed text-slate-600">
                Enter the personal email address linked to your account and we will send you a password reset link.
            </p>
        </div>

        @foreach (['error' => 'danger', 'success' => 'success', 'info' => 'info'] as $key => $type)
            @if (session($key))
                <x-ui.alert :type="$type" class="mb-5">{{ session($key) }}</x-ui.alert>
            @endif
        @endforeach

        <form action="{{ route('password.email') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            <x-ui.input
                id="forgot_email"
                name="email"
                type="email"
                label="Personal email address"
                placeholder="e.g. juandelacruz@gmail.com"
                autocomplete="email"
                required
                wrapperClass="m-0"
            />
            <x-ui.button type="submit" icon="mail" class="w-full justify-center">
                Email Password Reset Link
            </x-ui.button>
        </form>

        <div class="mt-6 border-t border-slate-200 pt-5 text-sm text-slate-600">
            Remembered your password? <a href="{{ route('login') }}"
                class="font-semibold text-primary focus-visible:outline-2 focus-visible:outline-primary">Back to Sign In</a>
        </div>
    </x-ui.card>
</div>
@endsection
