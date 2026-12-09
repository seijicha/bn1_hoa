@props(['roles', 'activeRoleId' => null])

<x-ui.table :headers="['Role', 'Identifier', 'Description', 'Assignments', 'Actions']" id="roles-directory-table">
    @forelse ($roles as $role)
        @php
            $isSelectedMatrixRole = $activeRoleId === $role->id;
        @endphp
        <tr wire:key="role-{{ $role->id }}" data-role-row="{{ $role->id }}" class="{{ $isSelectedMatrixRole ? 'bg-primary-light/20' : '' }}">
            <td class="whitespace-nowrap py-3 pl-4 pr-3.5 align-middle sm:pl-5">
                <div class="flex items-center gap-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg {{ $role->isSystem() ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-600' }}" aria-hidden="true">
                        <x-ui.icon :name="$role->isSystem() ? 'shield-check' : 'shield'" :size="16" />
                    </span>
                    <div class="min-w-0">
                        <button
                            type="button"
                            wire:click="selectRole({{ json_encode($role->name) }})"
                            class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary"
                        >
                            {{ $role->display_name }}
                        </button>
                        @if ($role->isSystem())
                            <span class="mt-0.5 block text-xs text-slate-500">System role</span>
                        @endif
                    </div>
                </div>
            </td>
            <td class="whitespace-nowrap px-3.5 py-3 align-middle text-xs">
                <code class="inline-block rounded border border-slate-200/80 bg-slate-100/80 px-2 py-0.5 font-mono font-medium text-slate-700">{{ $role->name }}</code>
            </td>
            <td class="w-full min-w-56 px-3.5 py-3 align-middle text-sm leading-relaxed text-slate-700 wrap-anywhere">
                {{ $role->description ?: 'No description provided.' }}
            </td>
            <td class="whitespace-nowrap px-3.5 py-3 align-middle text-sm text-slate-700">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                    <x-ui.icon name="users" :size="12" class="text-slate-500" />
                    <span>{{ $role->users_count }} {{ Str::plural('account', $role->users_count) }}</span>
                </span>
            </td>
            <td class="min-w-40 whitespace-nowrap py-3 pl-3.5 pr-4 align-middle text-right sm:pr-5">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="pencil" wire:click="editRole({{ $role->id }})" aria-label="Edit {{ $role->display_name }}" title="Edit role">Edit</x-ui.button>
                    <x-ui.button variant="outline" size="sm" icon="trash-2" class="text-rose-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700" wire:click="confirmDelete({{ $role->id }})" :disabled="$role->isSystem() || $role->users_count > 0" :aria-label="$role->isSystem() || $role->users_count > 0 ? 'Cannot delete a system or assigned role' : 'Delete '.$role->display_name" title="Delete role">Delete</x-ui.button>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="px-6 py-14 text-center">
                <x-ui.icon name="shield" :size="28" class="mx-auto mb-3 text-slate-500" />
                <h2 class="m-0 text-base font-semibold text-slate-900">No roles match your search</h2>
                <p class="mb-4 mt-2 text-sm text-slate-600">Try another name or clear your search.</p>
                <x-ui.button variant="subtle" wire:click="clearFilters">Clear search</x-ui.button>
            </td>
        </tr>
    @endforelse
</x-ui.table>
