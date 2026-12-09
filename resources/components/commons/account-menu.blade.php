@props(['logoutRoute' => 'logout', 'onDark' => false])

@auth
    <x-ui.dropdown align="right" width="w-64" :headerTitle="auth()->user()->name" :headerRole="auth()->user()->roleLabel()"
        :headerSubtitle="auth()->user()->email ?? auth()->user()->username">
        <x-slot:trigger>
            <x-ui.button :variant="$onDark ? 'ghost' : 'outline'" icon="user" aria-label="User profile menu" :title="auth()->user()->name"
                @class([
                    'rounded-full',
                    'border border-white/20 bg-white/10 text-white hover:bg-white/20 hover:text-white active:bg-white/25 focus-visible:outline-white' => $onDark,
                ]) />
        </x-slot:trigger>
        <div class="space-y-2 p-2">
            @if (auth()->user()->isResident())
                <x-ui.button :href="route('portal.profile.index')" variant="subtle" icon="user-check" class="w-full justify-start">My Profile &amp; Verification</x-ui.button>
            @else
                <p class="m-0 px-2 py-1 text-xs leading-relaxed text-slate-500">Account profile editing is not available yet.</p>
            @endif
            <form action="{{ route($logoutRoute) }}" method="POST" class="m-0">
                @csrf
                <x-ui.button type="submit" variant="outline" icon="log-out" class="w-full">Sign Out</x-ui.button>
            </form>
        </div>
    </x-ui.dropdown>
@endauth
