@props(['users'])

<x-ui.table :headers="['User Account', 'Role', 'Residence Location', 'Account Status', 'Last Activity', 'Actions']">
    @forelse ($users as $user)
        <tr wire:key="user-{{ $user->id }}" data-user-row="{{ $user->id }}">
            <td class="px-4 py-4">
                <div class="flex min-w-56 items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary/10 font-semibold text-primary" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                    <div class="min-w-0">
                        <button type="button" wire:click="showUser({{ $user->id }})" class="border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 cursor-pointer hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $user->name }}</button>
                        <p class="m-0 mt-1 text-xs text-slate-600 break-all">{{ $user->email }}</p>
                        @if ($user->mobile_number)<p class="m-0 mt-1 text-xs text-slate-600">{{ $user->mobile_number }}</p>@endif
                    </div>
                </div>
            </td>
            <td class="px-4 py-4"><x-ui.badge variant="brand">{{ $user->roleLabel() }}</x-ui.badge></td>
            <td class="px-4 py-4 text-sm text-slate-700"><span class="block min-w-36">{{ trim($user->house_no.' '.$user->street_name) ?: 'Not provided' }}</span></td>
            <td class="px-4 py-4"><x-ui.badge :variant="$user->is_active ? 'success' : 'warning'">{{ $user->is_active ? 'Active' : 'Inactive' }}</x-ui.badge></td>
            <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600">{{ $user->last_login_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Never signed in' }}</td>
            <td class="px-4 py-4">
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="white" size="sm" icon="pencil" wire:click="editUser({{ $user->id }})" aria-label="Edit {{ $user->name }}" />
                    <x-ui.dropdown align="right">
                        <x-slot:trigger><x-ui.button variant="white" size="sm" icon="ellipsis" aria-label="More actions for {{ $user->name }}" data-dropdown-trigger /></x-slot:trigger>
                        <x-ui.button variant="white" class="w-full justify-start" wire:click="showUser({{ $user->id }})" x-on:click="close(true)" icon="user">View details</x-ui.button>
                        <x-ui.button variant="white" class="w-full justify-start" wire:click="confirmUserAction({{ $user->id }}, 'status')" x-on:click="close(true)" :disabled="$user->id === auth()->id()" icon="power">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</x-ui.button>
                        <x-ui.button variant="white" class="w-full justify-start" wire:click="confirmUserAction({{ $user->id }}, 'password')" x-on:click="close(true)" icon="key-round">Reset password</x-ui.button>
                        <x-ui.button variant="white" class="w-full justify-start text-red-700" wire:click="confirmUserAction({{ $user->id }}, 'delete')" x-on:click="close(true)" :disabled="$user->id === auth()->id()" icon="trash-2">Delete account</x-ui.button>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-6 py-14 text-center">
            <x-ui.icon name="users" :size="28" class="mx-auto mb-3 text-slate-500" />
            <h2 class="m-0 text-base font-semibold text-slate-900">No accounts match your search</h2>
            <p class="mb-4 mt-2 text-sm text-slate-600">Try another name, role or account status.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
