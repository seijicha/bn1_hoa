<div class="mx-auto max-w-lg px-4 py-12 sm:px-6 sm:py-16">
    <x-ui.card bodyClass="p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="m-0 mb-2 font-serif text-3xl font-bold text-slate-900">Resident Sign In</h1>
            <p class="m-0 text-sm leading-relaxed text-slate-600">Enter your credentials to access the resident portal.
            </p>
        </div>
        @foreach (['error' => 'danger', 'success' => 'success', 'info' => 'info'] as $key => $type)
            @if (session($key))
                <x-ui.alert :type="$type" class="mb-5">{{ session($key) }}</x-ui.alert>
            @endif
        @endforeach
        <form id="loginForm" action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            <x-ui.input id="login_identifier" name="login" label="Username or Email Address"
                placeholder="e.g. juandelacruz or user@example.com" autocomplete="username" required
                wrapperClass="m-0" />
            <x-ui.input id="login_password" name="password" type="password" label="Password" :revealable="true"
                autocomplete="current-password" required wrapperClass="m-0" />
            <div class="flex flex-wrap items-center justify-between gap-3">
                <x-ui.checkbox name="remember" label="Remember me on this device" :checked="(bool) old('remember')" />
                <a href="{{ route('password.request') }}" id="forgotPasswordBtn"
                    class="text-sm font-semibold text-primary hover:text-primary-hover hover:underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary transition">Forgot
                    password?</a>
            </div>
            <x-ui.button type="submit" id="submitLoginBtn" class="w-full">Sign In</x-ui.button>
        </form>

        <div class="my-5 flex items-center gap-3" aria-hidden="true">
            <div class="h-px flex-1 bg-slate-200"></div>
            <span class="text-xs font-medium text-slate-500">or</span>
            <div class="h-px flex-1 bg-slate-200"></div>
        </div>

        <x-ui.button :href="route('auth.google.redirect', ['portal' => 'resident'])" variant="outline" icon="mail"
            id="residentGoogleLoginBtn" class="w-full justify-center">
            Continue with Google
        </x-ui.button>

        <div class="mt-6 border-t border-slate-200 pt-5 text-sm text-slate-600">
            Don't have an account yet? <a href="{{ route('register') }}" id="registerLink"
                class="font-semibold text-primary focus-visible:outline-2 focus-visible:outline-primary">Register
                here</a>
        </div>
    </x-ui.card>
</div>