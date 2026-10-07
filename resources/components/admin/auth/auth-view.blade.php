<div class="w-full flex items-center justify-center py-12 sm:py-16 lg:py-20 px-4 sm:px-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 w-full max-w-4xl bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200">
        <!-- Left Column: Administrative Console Banner -->
        <div class="lg:col-span-6 relative bg-slate-900 p-8 sm:p-12 flex flex-col justify-between overflow-hidden text-white min-h-72 lg:min-h-full">
            <!-- Subtle Radial Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-950 opacity-95"></div>

            <!-- Decorative Ambient Glow & Geometry -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
                <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full bg-primary/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-16 w-80 h-80 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

                <!-- Subtle Grid Dots -->
                <div class="absolute top-8 right-8 grid grid-cols-4 gap-2.5 opacity-30 pointer-events-none">
                    @for ($i = 0; $i < 24; $i++)
                        <span class="w-1 h-1 rounded-full bg-emerald-400 block"></span>
                    @endfor
                </div>
            </div>

            <!-- Top Brand Badge -->
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur border border-white/10 text-xs font-semibold text-emerald-300 mb-6">
                    <x-ui.icon name="shield-check" :size="15" />
                    <span>Administrative Console</span>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-white mb-3">
                    Bagong Nayon 1
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed max-w-sm">
                    Restricted management access for authorized HOA Board Members, Secretariat Officers, and Field Staff.
                </p>
            </div>

            <!-- Bottom Security Notice -->
            <div class="relative z-10 pt-8 border-t border-white/10 mt-8">
                <div class="flex items-center gap-3 text-xs text-slate-400">
                    <x-ui.icon name="lock" :size="16" class="text-primary-light shrink-0" />
                    <span>Protected access. All administrative activity is audited and logged.</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Admin Sign-in Form -->
        <div class="lg:col-span-6 p-8 sm:p-12 bg-white flex flex-col justify-center">
            <div class="mb-6">
                <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-primary mb-2">
                    <x-ui.icon name="shield" :size="14" />
                    <span>HOA Staff &amp; Officers</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-800 m-0">Sign In</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 m-0">
                    Enter your staff or administrative credentials to continue.
                </p>
            </div>

            <!-- Flash Error / Status Alerts -->
            @if (session('error'))
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    {{ session('error') }}
                </x-ui.alert>
            @endif

            @if (session('success'))
                <x-ui.alert type="success" :dismissible="true" class="mb-4">
                    {{ session('success') }}
                </x-ui.alert>
            @endif

            @if (session('info'))
                <x-ui.alert type="info" :dismissible="true" class="mb-4">
                    {{ session('info') }}
                </x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert type="danger" :dismissible="true" class="mb-4">
                    @foreach ($errors->all() as $error)
                        <p class="m-0">{{ $error }}</p>
                    @endforeach
                </x-ui.alert>
            @endif

            <!-- Admin Sign In Form -->
            <form id="adminLoginForm" action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <!-- Username or Email Field -->
                <div>
                    <label for="admin_login_identifier" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Username or Official Email
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 pointer-events-none flex items-center">
                            <x-ui.icon name="user" :size="18" />
                        </span>
                        <input
                            type="text"
                            id="admin_login_identifier"
                            name="login"
                            class="w-full pl-11 pr-4 py-3 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition duration-150"
                            placeholder="e.g., admin or admin@bagongnayon1hoa.org"
                            value="{{ old('login') }}"
                            required
                            autocomplete="username"
                            autofocus
                        >
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="admin_login_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 pointer-events-none flex items-center">
                            <x-ui.icon name="lock" :size="18" />
                        </span>
                        <input
                            type="password"
                            id="admin_login_password"
                            name="password"
                            class="w-full pl-11 pr-4 py-3 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition duration-150"
                            placeholder="Enter your security password"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                </div>

                <!-- Remember Me & Forgot Password Row -->
                <div class="flex items-center justify-between text-xs sm:text-sm text-slate-500 mt-1 mb-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-slate-300 accent-primary cursor-pointer"
                        >
                        <span class="text-slate-600">Keep me signed in</span>
                    </label>

                    <button
                        type="button"
                        class="text-xs sm:text-sm text-slate-500 hover:text-primary hover:underline cursor-pointer bg-transparent border-0 p-0"
                        id="adminForgotPasswordBtn"
                    >
                        Forgot password?
                    </button>
                </div>

                <!-- Sign In Action Button -->
                <button
                    type="submit"
                    class="w-full py-3.5 px-6 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 transition duration-150 cursor-pointer flex items-center justify-center gap-2 tracking-wide mt-2"
                    id="submitAdminLoginBtn"
                >
                    <x-ui.icon name="log-in" :size="17" />
                    <span>Sign In to Console</span>
                </button>
            </form>

            <!-- Bottom Resident & Public Portal Links -->
            <div class="flex flex-col items-center justify-center gap-2 mt-6 pt-6 border-t border-slate-100 text-xs text-slate-500">
                <div class="flex items-center gap-1.5">
                    <span>Are you a resident?</span>
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">
                        Resident Portal Sign In &rarr;
                    </a>
                </div>
                <div>
                    <a href="{{ route('public.landing') }}" class="text-slate-400 hover:text-slate-600 hover:underline">
                        &larr; Back to Community Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Admin Password Recovery -->
<x-ui.modal id="adminForgotModal" title="Administrator Credentials Assistance" size="sm">
    <div class="py-2">
        <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
            For security compliance, administrative password resets cannot be performed self-service. Please contact the HOA IT Officer or Systems Administrator directly.
        </p>
        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1.5">
            <div class="font-semibold text-slate-900">HOA Secretariat &amp; IT Office:</div>
            <div>Email: <a href="mailto:admin@bagongnayon1hoa.org" class="text-primary hover:underline">admin@bagongnayon1hoa.org</a></div>
            <div>Direct Hotline: (02) 8123 4567</div>
        </div>
    </div>
    <x-slot:footer>
        <x-ui.button variant="secondary" size="sm" id="closeAdminForgotBtn" data-modal-close>
            Close
        </x-ui.button>
    </x-slot:footer>
</x-ui.modal>

@push('scripts')
<script>
    $(function () {
        const $adminForgotModal = $('#adminForgotModal');

        function openAdminModal($modal) {
            if ($modal.length) {
                $modal.removeClass('hidden').addClass('flex');
                $('body').addClass('overflow-hidden');
            }
        }

        function closeAdminModal($modal) {
            if ($modal.length) {
                $modal.addClass('hidden').removeClass('flex');
                $('body').removeClass('overflow-hidden');
            }
        }

        $('#adminForgotPasswordBtn').on('click', function () {
            openAdminModal($adminForgotModal);
        });

        $('[data-modal-close]').on('click', function () {
            const $modal = $(this).closest('[data-modal]');
            closeAdminModal($modal);
        });

        $adminForgotModal.on('click', function (e) {
            if (e.target === this) {
                closeAdminModal($(this));
            }
        });
    });
</script>
@endpush
