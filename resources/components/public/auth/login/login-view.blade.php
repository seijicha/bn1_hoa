<div class="mx-auto max-w-lg px-4 py-12 sm:px-6 sm:py-16">
    <x-ui.card bodyClass="p-6 sm:p-8">
        <h1 class="m-0 mb-2 font-serif text-3xl font-bold text-slate-900">Resident Sign In</h1>
        <p class="mb-6 text-sm leading-relaxed text-slate-600">Enter your credentials to access the resident portal.</p>
        @foreach (['error' => 'danger', 'success' => 'success', 'info' => 'info'] as $key => $type)
            @if (session($key))
                <x-ui.alert :type="$type" class="mb-4">{{ session($key) }}</x-ui.alert>
            @endif
        @endforeach
        <form id="loginForm" action="{{ route('login.submit') }}" method="POST" class="space-y-5">
            @csrf
            <x-ui.input id="login_identifier" name="login" label="Username or Email Address" placeholder="e.g. juandelacruz or user@example.com" autocomplete="username" required wrapperClass="m-0" />
            <x-ui.input id="login_password" name="password" type="password" label="Password" :revealable="true" autocomplete="current-password" required wrapperClass="m-0" />
            <div class="flex flex-wrap items-center justify-between gap-3">
                <x-ui.checkbox name="remember" label="Remember me on this device" :checked="(bool) old('remember')" />
                <x-ui.button variant="subtle" size="sm" id="forgotPasswordBtn" x-data x-on:click="$dispatch('ui-modal-open', { id: 'forgotPasswordModal' })">Forgot password?</x-ui.button>
            </div>
            <x-ui.button type="submit" id="submitLoginBtn" class="w-full">Sign In</x-ui.button>
        </form>
        <div class="mt-6 border-t border-slate-200 pt-5 text-sm text-slate-600">
            Don't have an account yet? <a href="{{ route('register') }}" id="registerLink" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Register here</a>
        </div>
    </x-ui.card>
    <x-ui.modal id="forgotPasswordModal" title="Password assistance" size="sm">
        <x-commons.notice-box icon="info" variant="info">Online password reset is not available. Contact the HOA office for help recovering your account.</x-commons.notice-box>
        <x-ui.button :href="route('public.contact')" icon="phone">Contact the HOA office</x-ui.button>
    </x-ui.modal>
</div>
