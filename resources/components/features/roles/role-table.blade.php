@props(['roles'])

<x-ui.table :headers="['Role', 'Identifier', 'Description', 'Assignments', 'Actions']" id="roles-directory-table">
    @forelse ($roles as $role)
        <tr wire:key="role-{{ $role->id }}" data-role-row="{{ $role->id }}">
            <td class="px-4 py-4">
                <span class="block whitespace-nowrap text-sm font-semibold text-slate-950">{{ $role->display_name }}</span>
                @if ($role->isSystem())<span class="mt-1 block text-xs text-slate-600">System role</span>@endif
            </td>
            <td class="px-4 py-4 text-xs text-slate-600"><code>{{ $role->name }}</code></td>
            <td class="min-w-56 px-4 py-4 text-sm leading-relaxed text-slate-700 wrap-anywhere">{{ $role->description ?: 'No description provided.' }}</td>
            <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-700">{{ $role->users_count }} {{ Str::plural('account', $role->users_count) }}</td>
            <td class="px-4 py-4">
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="white" size="sm" icon="pencil" wire:click="editRole({{ $role->id }})" aria-label="Edit {{ $role->display_name }}" />
                    <x-ui.button variant="white" size="sm" icon="trash-2" wire:click="confirmDelete({{ $role->id }})" :disabled="$role->isSystem() || $role->users_count > 0" :aria-label="$role->isSystem() || $role->users_count > 0 ? 'Cannot delete a system or assigned role' : 'Delete '.$role->display_name" />
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="px-6 py-14 text-center">
            <x-ui.icon name="shield" :size="28" class="mx-auto mb-3 text-slate-500" />
            <h2 class="m-0 text-base font-semibold text-slate-900">No roles match your search</h2>
            <p class="mb-4 mt-2 text-sm text-slate-600">Try another name or clear your search.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear search</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
