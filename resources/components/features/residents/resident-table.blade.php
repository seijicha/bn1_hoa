@props(['residents'])

<x-ui.table :headers="['Resident Profile', 'Residency Type', 'Property / Address in BN1', 'Emergency Contact', 'Standing & Status', 'Actions']" data-resident-table-wrapper>
    @forelse ($residents as $resident)
        <tr wire:key="resident-{{ $resident->id }}" data-resident-row="{{ $resident->id }}">
            <td class="px-4 py-4">
                <div class="flex min-w-56 items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary/10 font-semibold text-primary" aria-hidden="true">{{ mb_substr($resident->name, 0, 1) }}</span>
                    <div class="min-w-0">
                        <button type="button" wire:click="showResident({{ $resident->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $resident->name }}</button>
                        <p class="m-0 mt-1 break-all text-xs text-slate-600">{{ $resident->email }}</p>
                        @if ($resident->mobile_number)<p class="m-0 mt-1 text-xs text-slate-600">{{ $resident->mobile_number }}</p>@endif
                    </div>
                </div>
            </td>
            <td class="px-4 py-4"><x-ui.badge :variant="match ($resident->residency_type) { 'homeowner' => 'success', 'tenant' => 'info', default => 'neutral' }">{{ $resident->residency_type ? $resident->residencyTypeLabel() : 'Not provided' }}</x-ui.badge></td>
            <td class="min-w-40 px-4 py-4 text-sm text-slate-700">
                <span class="block font-medium">{{ $resident->house_no ?: 'Not provided' }}</span>
                <span class="mt-1 block text-xs text-slate-600">{{ $resident->street_name ?: 'Street not provided' }}</span>
            </td>
            <td class="min-w-40 px-4 py-4 text-sm text-slate-700">
                {{ $resident->emergency_contact_name ?: 'Not provided' }}
                @if ($resident->emergency_contact_phone)<span class="mt-1 block text-xs text-slate-600">{{ $resident->emergency_contact_phone }}</span>@endif
            </td>
            <td class="px-4 py-4">
                <div class="flex flex-col items-start gap-2">
                    <x-ui.badge :variant="$resident->is_active ? 'success' : 'warning'">{{ $resident->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                    <span class="whitespace-nowrap text-xs text-slate-600">{{ $resident->email_verified_at ? 'Verified account' : 'Unverified account' }}</span>
                </div>
            </td>
            <td class="px-4 py-4">
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="white" size="sm" icon="pencil" wire:click="editResident({{ $resident->id }})" aria-label="Edit {{ $resident->name }}" />
                    <x-ui.dropdown align="right">
                        <x-slot:trigger><x-ui.button variant="white" size="sm" icon="ellipsis" aria-label="More actions for {{ $resident->name }}" /></x-slot:trigger>
                        <x-ui.button variant="white" class="w-full justify-start" icon="user" wire:click="showResident({{ $resident->id }})" x-on:click="close(true)">View details</x-ui.button>
                        <x-ui.button variant="white" class="w-full justify-start" icon="power" wire:click="confirmResidentAction({{ $resident->id }}, 'status')" x-on:click="close(true)">{{ $resident->is_active ? 'Deactivate account' : 'Activate account' }}</x-ui.button>
                        <x-ui.button variant="white" class="w-full justify-start" icon="trash-2" wire:click="confirmResidentAction({{ $resident->id }}, 'delete')" x-on:click="close(true)">Delete resident</x-ui.button>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-6 py-14 text-center">
            <x-ui.icon name="users" :size="28" class="mx-auto mb-3 text-slate-500" />
            <h2 class="m-0 text-base font-semibold text-slate-900">No residents match your filters</h2>
            <p class="mb-4 mt-2 text-sm text-slate-600">Try another name, classification or street.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
