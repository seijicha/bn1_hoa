@props(['user' => null])

<x-ui.modal id="view-user-modal" title="User details" size="lg" wire:ignore.self>
    @if ($user)
        <div class="flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
                <div class="flex min-w-0 items-center gap-3.5">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 font-display text-lg font-bold uppercase text-primary ring-1 ring-primary/15" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                    <div class="flex min-w-0 flex-col gap-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="m-0 font-display text-lg font-bold text-slate-950">{{ $user->name }}</h2>
                            @if ($user->username)
                                <code class="rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-slate-600 ring-1 ring-slate-200/80">&#64;{{ $user->username }}</code>
                            @endif
                        </div>
                        <p class="m-0 break-all text-xs text-slate-600">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge :variant="$user->role === 'admin' ? 'primary' : ($user->role === 'staff' ? 'info' : 'neutral')">{{ $user->roleLabel() }}</x-ui.badge>
                    <x-ui.badge :variant="$user->is_active ? 'success' : 'warning'" dot>{{ $user->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                </div>
            </div>

            <div class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                    <x-ui.icon name="shield-check" :size="15" class="text-primary" />
                    <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Account &amp; Access</h3>
                </div>
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2">
                    @foreach ([
                        'Account ID' => '#'.$user->id,
                        'Username' => $user->username,
                        'Role' => $user->roleLabel(),
                        'Mobile number' => $user->mobile_number,
                        'Last sign-in (Philippine time)' => $user->last_login_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs text-slate-500">{{ $label }}</dt>
                            <dd class="m-0 mt-0.5 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not provided' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                    <x-ui.icon name="map-pin" :size="15" class="text-primary" />
                    <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Residence &amp; Emergency Contact</h3>
                </div>
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2">
                    @foreach ([
                        'Residency type' => $user->residency_type ? ucfirst($user->residency_type) : null,
                        'House / block and lot' => $user->house_no,
                        'Street' => $user->street_name,
                        'Move-in date' => $user->move_in_date?->format('M j, Y'),
                        'Emergency contact' => $user->emergency_contact_name,
                        'Emergency phone' => $user->emergency_contact_phone,
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs text-slate-500">{{ $label }}</dt>
                            <dd class="m-0 mt-0.5 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not provided' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
