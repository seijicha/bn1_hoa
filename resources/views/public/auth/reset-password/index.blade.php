@extends('layouts.guest')

@section('title', 'Set New Password — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="mx-auto max-w-lg px-4 py-12 sm:px-6 sm:py-16">
    <x-ui.card bodyClass="p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="m-0 mb-2 font-serif text-3xl font-bold text-slate-900">Choose a new password</h1>
            <p class="m-0 text-sm leading-relaxed text-slate-600">
                Enter your personal email address and set a new password for your BN1 HOA account.
            </p>
        </div>

        @if ($errors->any())
            <x-ui.alert type="danger" class="mb-5">{{ $errors->first() }}</x-ui.alert>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <x-ui.input
                id="reset_email"
                name="email"
                type="email"
                label="Personal email address"
                :value="old('email', $email)"
                autocomplete="email"
                required
                wrapperClass="m-0"
            />
            <x-ui.input
                id="reset_password"
                name="password"
                type="password"
                label="New password"
                :revealable="true"
                autocomplete="new-password"
                required
                wrapperClass="m-0"
            />
            <x-ui.input
                id="reset_password_confirmation"
                name="password_confirmation"
                type="password"
                label="Confirm new password"
                :revealable="true"
                autocomplete="new-password"
                required
                wrapperClass="m-0"
            />

            <x-ui.button type="submit" icon="key-round" class="w-full justify-center">
                Reset Password
            </x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection
