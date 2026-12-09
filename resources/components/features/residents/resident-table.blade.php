@props(['residents'])

<x-ui.table :headers="['Resident Profile', 'Residency Type', 'Property / Address in BN1', 'Emergency Contact', 'Standing & Status', 'Actions']" data-resident-table-wrapper>
    @forelse ($residents as $resident)
        @php
            $residencyVariant = match ($resident->residency_type) {
                'homeowner' => 'success',
                'tenant' => 'info',
                default => 'neutral',
            };
            $residencyIcon = match ($resident->residency_type) {
                'homeowner' => 'home',
                'tenant' => 'key-round',
                default => 'users',
            };
        @endphp
        <tr wire:key="resident-{{ $resident->id }}" data-resident-row="{{ $resident->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="px-4 py-3.5 align-middle">
                <div class="flex min-w-60 items-center gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-xs font-bold uppercase text-primary ring-1 ring-primary/15" aria-hidden="true">{{ mb_substr($resident->name, 0, 1) }}</span>
                    <div class="flex min-w-0 flex-col gap-0.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" wire:click="showResident({{ $resident->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $resident->name }}</button>
                            @if ($resident->username)
                                <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600">&#64;{{ $resident->username }}</code>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs text-slate-600">
                            <span class="break-all">{{ $resident->email }}</span>
                            @if ($resident->mobile_number)
                                <span class="text-slate-300" aria-hidden="true">&middot;</span>
                                <span class="whitespace-nowrap font-mono text-[11px] text-slate-500">{{ $resident->mobile_number }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <td class="whitespace-nowrap px-4 py-3.5 align-middle">
                <x-ui.badge :variant="$residencyVariant" :icon="$residencyIcon">{{ $resident->residency_type ? $resident->residencyTypeLabel() : 'Not provided' }}</x-ui.badge>
            </td>
            <td class="min-w-44 px-4 py-3.5 align-middle text-sm text-slate-700">
                <div class="flex items-start gap-1.5">
                    <x-ui.icon name="map-pin" :size="14" class="mt-0.5 shrink-0 text-slate-400" />
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs font-semibold text-slate-800">{{ $resident->house_no ?: 'Not provided' }}</span>
                        <span class="text-xs text-slate-500">{{ $resident->street_name ?: 'Street not provided' }}</span>
                    </div>
                </div>
            </td>
            <td class="min-w-40 px-4 py-3.5 align-middle text-sm text-slate-700">
                @if ($resident->emergency_contact_name)
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs font-medium text-slate-800">{{ $resident->emergency_contact_name }}</span>
                        @if ($resident->emergency_contact_phone)
                            <span class="inline-flex items-center gap-1 font-mono text-[11px] text-slate-500">
                                <x-ui.icon name="phone" :size="11" class="text-slate-400" />
                                {{ $resident->emergency_contact_phone }}
                            </span>
                        @endif
                    </div>
                @else
                    <span class="text-xs italic text-slate-400">Not provided</span>
                @endif
            </td>
            <td class="px-4 py-3.5 align-middle">
                <div class="flex flex-col items-start gap-1.5">
                    <x-ui.badge :variant="$resident->is_active ? 'success' : 'warning'" dot>{{ $resident->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                    <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $resident->email_verified_at ? 'border-emerald-200/80 bg-emerald-50/70 text-emerald-800' : 'border-slate-200/80 bg-slate-50 text-slate-500' }}">
                        {{ $resident->email_verified_at ? 'Verified account' : 'Unverified account' }}
                    </span>
                </div>
            </td>
            <td class="min-w-52 px-4 py-3.5 align-middle text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="eye" wire:click="showResident({{ $resident->id }})" title="View resident details">View</x-ui.button>
                    <x-ui.button variant="outline" size="sm" icon="pencil" wire:click="editResident({{ $resident->id }})" aria-label="Edit {{ $resident->name }}" title="Edit resident">Edit</x-ui.button>
                    <x-ui.dropdown align="right" width="w-48">
                        <x-slot:trigger><x-ui.button variant="outline" size="sm" icon="ellipsis" aria-label="More actions for {{ $resident->name }}">More</x-ui.button></x-slot:trigger>
                        <div class="flex flex-col gap-1 p-1.5">
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="power" wire:click="confirmResidentAction({{ $resident->id }}, 'status')" x-on:click="close(true)">{{ $resident->is_active ? 'Deactivate account' : 'Activate account' }}</x-ui.button>
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 text-red-700 shadow-none hover:bg-red-50 hover:text-red-800" icon="trash-2" wire:click="confirmResidentAction({{ $resident->id }}, 'delete')" x-on:click="close(true)">Delete resident</x-ui.button>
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
            <h2 class="m-0 text-base font-semibold text-slate-900">No residents match your filters</h2>
            <p class="mb-4 mt-1.5 text-sm text-slate-600">Try another name, classification or street.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
