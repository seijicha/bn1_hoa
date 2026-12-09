@props(['users'])

<x-ui.table :headers="['User Account', 'Role', 'Residence Location', 'Account Status', 'Last Activity', 'Actions']">
    @forelse ($users as $user)
        @php
            $roleVariant = match ($user->role) {
                'admin' => 'primary',
                'staff' => 'info',
                default => 'neutral',
            };
            $roleIcon = match ($user->role) {
                'admin' => 'shield-check',
                'staff' => 'briefcase',
                default => 'user',
            };
            $location = trim(($user->house_no ? $user->house_no.', ' : '').($user->street_name ?? ''), ', ');
        @endphp
        <tr wire:key="user-{{ $user->id }}" data-user-row="{{ $user->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="px-4 py-3.5 align-middle">
                <div class="flex min-w-60 items-center gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-xs font-bold uppercase text-primary ring-1 ring-primary/15" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                    <div class="flex min-w-0 flex-col gap-0.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" wire:click="showUser({{ $user->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $user->name }}</button>
                            @if ($user->username)
                                <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600">&#64;{{ $user->username }}</code>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs text-slate-600">
                            <span class="break-all">{{ $user->email }}</span>
                            @if ($user->mobile_number)
                                <span class="text-slate-300" aria-hidden="true">&middot;</span>
                                <span class="whitespace-nowrap font-mono text-[11px] text-slate-500">{{ $user->mobile_number }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <td class="whitespace-nowrap px-4 py-3.5 align-middle">
                <div class="flex flex-col items-start gap-1">
                    <x-ui.badge :variant="$roleVariant" :icon="$roleIcon">{{ $user->roleLabel() }}</x-ui.badge>
                    @if ($user->role === 'resident' && $user->residency_type)
                        <span class="pl-1 text-[11px] font-medium text-slate-500">{{ $user->residencyTypeLabel() }}</span>
                    @endif
                </div>
            </td>
            <td class="px-4 py-3.5 align-middle text-sm text-slate-700">
                @if ($location !== '')
                    <div class="flex min-w-40 items-start gap-1.5">
                        <x-ui.icon name="map-pin" :size="14" class="mt-0.5 shrink-0 text-slate-400" />
                        <span class="text-xs font-medium leading-snug text-slate-700">{{ $location }}</span>
                    </div>
                @else
                    <span class="text-xs italic text-slate-400">Not provided</span>
                @endif
            </td>
            <td class="whitespace-nowrap px-4 py-3.5 align-middle">
                <x-ui.badge :variant="$user->is_active ? 'success' : 'warning'" dot>{{ $user->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
            </td>
            <td class="whitespace-nowrap px-4 py-3.5 align-middle">
                @if ($user->last_login_at)
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs font-medium text-slate-800">{{ $user->last_login_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }}</span>
                        <span class="text-[11px] text-slate-500">{{ $user->last_login_at->diffForHumans() }}</span>
                    </div>
                @else
                    <span class="inline-flex items-center gap-1 rounded-md border border-slate-200/80 bg-slate-50 px-2 py-0.5 text-xs text-slate-500">Never signed in</span>
                @endif
            </td>
            <td class="min-w-52 px-4 py-3.5 align-middle text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="eye" wire:click="showUser({{ $user->id }})" title="View user details">View</x-ui.button>
                    <x-ui.button variant="outline" size="sm" icon="pencil" wire:click="editUser({{ $user->id }})" aria-label="Edit {{ $user->name }}" title="Edit user">Edit</x-ui.button>
                    <x-ui.dropdown align="right" width="w-48">
                        <x-slot:trigger><x-ui.button variant="outline" size="sm" icon="ellipsis" aria-label="More actions for {{ $user->name }}" data-dropdown-trigger>More</x-ui.button></x-slot:trigger>
                        <div class="flex flex-col gap-1 p-1.5">
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" wire:click="confirmUserAction({{ $user->id }}, 'status')" x-on:click="close(true)" :disabled="$user->id === auth()->id()" icon="power">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</x-ui.button>
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" wire:click="confirmUserAction({{ $user->id }}, 'password')" x-on:click="close(true)" icon="key-round">Reset password</x-ui.button>
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 text-red-700 shadow-none hover:bg-red-50 hover:text-red-800" wire:click="confirmUserAction({{ $user->id }}, 'delete')" x-on:click="close(true)" :disabled="$user->id === auth()->id()" icon="trash-2">Delete account</x-ui.button>
                        </div>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-6 py-14 text-center">
            <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <x-ui.icon name="users" :size="22" />
            </div>
            <h2 class="m-0 text-base font-semibold text-slate-900">No accounts match your search</h2>
            <p class="mb-4 mt-1.5 text-sm text-slate-600">Try another name, role or account status.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
