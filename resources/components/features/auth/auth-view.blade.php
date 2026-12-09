<div class="mx-auto w-full max-w-md py-2 sm:py-6">
    <div class="mb-6 sm:mb-7 flex flex-col items-center text-center">
        <a href="{{ route('public.landing') }}"
            class="group inline-flex flex-col items-center gap-2.5 rounded-xl p-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo"
                class="size-14 sm:size-16 object-contain drop-shadow-md transition duration-200 group-hover:scale-105">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Barangay Bagong Nayon 1 HOA</span>
        </a>
        <h1 class="m-0 mt-3 sm:mt-4 font-display text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Welcome!</h1>
        <p class="m-0 mt-2 max-w-sm text-sm leading-relaxed text-slate-600">Sign in to the administrative console with your authorized HOA staff or administrator account.</p>
    </div>

    <x-ui.card bodyClass="p-5 sm:p-8" class="rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-900/5">
        <div class="flex flex-col gap-5">
            @if (session('error'))<x-ui.alert type="danger" :dismissible="false">{{ session('error') }}</x-ui.alert>@endif
            @if (session('info'))<x-ui.alert type="info" :dismissible="false">{{ session('info') }}</x-ui.alert>@endif
            @if ($errors->any())<x-ui.alert type="danger" :dismissible="false" role="alert">Sign-in failed. Check the details below and try again.</x-ui.alert>@endif

            <form id="adminLoginForm" action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col gap-5"
                x-data="{ submitting: false }" x-on:submit="submitting = true"
                x-on:pageshow.window="submitting = false">
                @csrf
                <x-ui.input id="admin-login-identifier" name="login" label="Username or Official Email" icon="user"
                    placeholder="e.g. admin or staff@bagongnayon1hoa.org" required autocomplete="username"
                    autocapitalize="none" spellcheck="false" autofocus wrapperClass="m-0" />
                <x-ui.input id="admin-login-password" type="password" name="password" label="Password" icon="lock"
                    placeholder="Enter your password" required autocomplete="current-password" revealable
                    wrapperClass="m-0" />

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <x-ui.checkbox id="admin-login-remember" name="remember" value="1" label="Remember me"
                        :checked="(bool) old('remember')" />
                    <button type="button"
                        class="cursor-pointer border-0 bg-transparent p-0 text-sm font-semibold text-primary underline-offset-4 transition hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-primary"
                        x-data x-on:click="$dispatch('ui-modal-open', { id: 'adminForgotModal' })">Forgot password?</button>
                </div>

                <x-ui.button type="submit" size="lg" class="w-full justify-center shadow-xs" icon="log-in"
                    x-bind:disabled="submitting">
                    <span x-text="submitting ? 'Signing in…' : 'Sign In'">Sign In</span>
                </x-ui.button>
            </form>

            <div class="flex items-center gap-3" aria-hidden="true">
                <div class="h-px flex-1 bg-slate-200"></div>
                <span class="text-xs font-medium text-slate-500">or</span>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>

            <x-ui.button :href="route('auth.google.redirect', ['portal' => 'admin'])" variant="outline" size="lg"
                icon="mail" id="adminGoogleLoginBtn" class="w-full justify-center">
                Continue with Google
            </x-ui.button>
        </div>
    </x-ui.card>

    <div class="mt-6 text-center text-sm text-slate-600">
        <a href="{{ route('public.landing') }}"
            class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition hover:text-slate-800">&larr; Back to Community Portal</a>
    </div>
</div>

<x-ui.modal id="adminForgotModal" title="Administrator credentials assistance" size="sm">
    <div class="flex flex-col gap-4">
        <x-commons.notice-box icon="info" variant="info" class="m-0">
            Administrative passwords cannot be reset from this page. Contact the HOA Secretariat or Systems Administrator for assistance.
        </x-commons.notice-box>
        <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
            <strong class="block text-xs font-bold uppercase tracking-wider text-slate-500">HOA Secretariat Office</strong>
            <div class="flex flex-col gap-2 text-sm text-slate-700">
                <a href="mailto:bagongnayon1hoa@gmail.com"
                    class="flex items-center gap-2 break-all font-medium text-primary hover:underline">
                    <x-ui.icon name="mail" :size="15" class="shrink-0 text-primary" />
                    <span>bagongnayon1hoa@gmail.com</span>
                </a>
                <a href="tel:+63281234567" class="flex items-center gap-2 font-medium text-primary hover:underline">
                    <x-ui.icon name="phone" :size="15" class="shrink-0 text-primary" />
                    <span>(02) 8123 4567</span>
                </a>
                <div class="flex items-center gap-2 border-t border-slate-200/70 pt-2 text-xs text-slate-500">
                    <x-ui.icon name="clock" :size="14" class="shrink-0 text-slate-400" />
                    <span>Mon &ndash; Fri, 8:00 AM &ndash; 5:00 PM PHT</span>
                </div>
            </div>
        </div>
    </div>
    <x-slot:footer>
        <x-ui.button variant="subtle" size="sm" data-modal-close>Close</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
