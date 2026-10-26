<div class="mx-auto w-full max-w-md px-4 py-10 sm:px-6 sm:py-14">
    <div class="mb-6">
        <h1 class="m-0 text-2xl font-bold tracking-tight text-slate-950">Welcome!</h1>
        <p class="mb-0 mt-2 text-sm leading-relaxed text-slate-600">Sign in to the administrative console with your authorized HOA staff or administrator account.</p>
    </div>
    <x-ui.card bodyClass="p-5 sm:p-6">
        <div class="space-y-5">
            @if (session('error'))<x-ui.alert type="danger" :dismissible="false">{{ session('error') }}</x-ui.alert>@endif
            @if (session('info'))<x-ui.alert type="info" :dismissible="false">{{ session('info') }}</x-ui.alert>@endif
            @if ($errors->any())<x-ui.alert type="danger" :dismissible="false" role="alert">Sign-in failed. Check the details below and try again.</x-ui.alert>@endif
            <form id="adminLoginForm" action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true" x-on:pageshow.window="submitting = false">
                @csrf
                <x-ui.input id="admin-login-identifier" name="login" label="Username or Official Email" required autocomplete="username" autocapitalize="none" spellcheck="false" autofocus wrapperClass="mb-0" />
                <x-ui.input id="admin-login-password" type="password" name="password" label="Password" required autocomplete="current-password" revealable wrapperClass="mb-0" />
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <x-ui.checkbox id="admin-login-remember" name="remember" value="1" label="Remember me" :checked="(bool) old('remember')" />
                    <x-ui.button variant="subtle" size="sm" x-data x-on:click="$dispatch('ui-modal-open', { id: 'adminForgotModal' })">Forgot password?</x-ui.button>
                </div>
                <x-ui.button type="submit" class="w-full justify-center" icon="log-in" x-bind:disabled="submitting"><span x-text="submitting ? 'Signing in…' : 'Sign In'">Sign In</span></x-ui.button>
            </form>
            <div class="border-t border-slate-200 pt-4">
                <p class="m-0 text-xs leading-relaxed text-slate-600">Need help accessing your account?</p>
                <x-ui.button variant="subtle" size="sm" x-data x-on:click="$dispatch('ui-modal-open', { id: 'adminForgotModal' })" class="mt-2">Contact your administrator</x-ui.button>
            </div>
        </div>
    </x-ui.card>
    <p class="mb-0 mt-5 text-center text-sm text-slate-600">Resident account? <a href="{{ route('login') }}" class="font-semibold text-primary underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-primary">Use the resident sign-in page</a></p>
</div>
<x-ui.modal id="adminForgotModal" title="Administrator credentials assistance" size="sm">
    <div class="space-y-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Administrative passwords cannot be reset from this page. Contact the HOA Secretariat or Systems Administrator for assistance.</p>
        <address class="space-y-2 text-sm not-italic text-slate-700">
            <strong class="block text-slate-900">HOA Secretariat Office</strong>
            <a href="mailto:admin@bagongnayon1hoa.org" class="block break-all text-primary underline underline-offset-4">admin@bagongnayon1hoa.org</a>
            <a href="tel:+63281234567" class="block text-primary underline underline-offset-4">(02) 8123 4567</a>
        </address>
    </div>
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
