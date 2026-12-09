@props(['advisories'])

<x-ui.table :headers="['Notice', 'Coverage & Schedule', 'Status & Priority', 'Issuer', 'Actions']" data-advisory-table-wrapper>
    @forelse ($advisories as $advisory)
        @php
            $categoryVariant = match ($advisory->category) {
                'emergency' => 'danger',
                'security' => 'info',
                'maintenance' => 'warning',
                'events' => 'primary',
                default => 'neutral',
            };
            $categoryIcon = match ($advisory->category) {
                'emergency' => 'triangle-alert',
                'security' => 'shield-check',
                'maintenance' => 'wrench',
                'events' => 'calendar',
                default => 'megaphone',
            };
        @endphp
        <tr wire:key="advisory-{{ $advisory->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="min-w-72 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-1.5">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600">{{ $advisory->reference_code }}</code>
                        <x-ui.badge :variant="$categoryVariant" :icon="$categoryIcon" size="sm">{{ $advisory->category_label }}</x-ui.badge>
                    </div>
                    <button type="button" wire:click="showAdvisory({{ $advisory->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold leading-snug text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $advisory->title }}</button>
                    <p class="m-0 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $advisory->summary }}</p>
                </div>
            </td>
            <td class="min-w-48 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-start gap-1.5">
                        <x-ui.icon name="map-pin" :size="14" class="mt-0.5 shrink-0 text-slate-400" />
                        <span class="text-xs font-medium leading-snug text-slate-800">{{ $advisory->affected_areas }}</span>
                    </div>
                    <div class="flex items-start gap-1.5">
                        <x-ui.icon name="clock" :size="13" class="mt-0.5 shrink-0 text-slate-400" />
                        <span class="text-xs leading-snug {{ $advisory->schedule_details ? 'text-slate-600' : 'italic text-slate-400' }}">{{ $advisory->schedule_details ?: 'No schedule specified' }}</span>
                    </div>
                </div>
            </td>
            <td class="min-w-40 px-4 py-3.5 align-top">
                <div class="flex flex-col items-start gap-1.5">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <x-ui.badge :variant="match ($advisory->status) { 'published' => 'success', 'draft' => 'warning', default => 'neutral' }" :dot="$advisory->status !== 'archived'">{{ ucfirst($advisory->status) }}</x-ui.badge>
                        @if ($advisory->is_pinned)<x-ui.badge variant="info" icon="pin" size="sm">Pinned</x-ui.badge>@endif
                        @if ($advisory->is_urgent)<x-ui.badge variant="danger" icon="triangle-alert" size="sm">Urgent</x-ui.badge>@endif
                    </div>
                    @if ($advisory->published_at)
                        <p class="m-0 text-[11px] font-medium text-slate-500">{{ $advisory->published_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }} PHT</p>
                    @endif
                </div>
            </td>
            <td class="min-w-44 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-1.5">
                        <x-ui.icon name="building-2" :size="14" class="shrink-0 text-slate-400" />
                        <span class="text-xs font-semibold text-slate-800">{{ $advisory->issuing_office }}</span>
                    </div>
                    <p class="m-0 pl-5 text-xs text-slate-500">By {{ $advisory->author?->name ?? 'Unrecorded author' }}</p>
                </div>
            </td>
            <td class="min-w-52 px-4 py-3.5 align-top text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="eye" wire:click="showAdvisory({{ $advisory->id }})" title="View advisory details">View</x-ui.button>
                    <x-ui.button variant="outline" size="sm" icon="pencil" wire:click="editAdvisory({{ $advisory->id }})" aria-label="Edit {{ $advisory->title }}" title="Edit advisory">Edit</x-ui.button>
                    <x-ui.dropdown align="right" width="w-48">
                        <x-slot:trigger><x-ui.button variant="outline" size="sm" icon="ellipsis" aria-label="More actions for {{ $advisory->reference_code }}">More</x-ui.button></x-slot:trigger>
                        <div class="flex flex-col gap-1 p-1.5">
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="pin" wire:click="togglePin({{ $advisory->id }})" x-on:click="close(true)">{{ $advisory->is_pinned ? 'Unpin notice' : 'Pin notice' }}</x-ui.button>
                            @foreach (['published' => ['Publish notice', 'globe'], 'draft' => ['Move to drafts', 'file-text'], 'archived' => ['Archive notice', 'archive']] as $status => [$label, $statusIcon])
                                @if ($advisory->status !== $status)
                                    <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" :icon="$statusIcon" wire:key="status-{{ $advisory->id }}-{{ $status }}" wire:click="confirmAdvisoryAction({{ $advisory->id }}, '{{ $status }}')" x-on:click="close(true)">{{ $label }}</x-ui.button>
                                @endif
                            @endforeach
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 text-red-700 shadow-none hover:bg-red-50 hover:text-red-800" icon="trash-2" wire:click="confirmAdvisoryAction({{ $advisory->id }}, 'delete')" x-on:click="close(true)">Delete advisory</x-ui.button>
                        </div>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="px-6 py-14 text-center">
            <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <x-ui.icon name="megaphone" :size="22" />
            </div>
            <h2 class="m-0 text-base font-semibold text-slate-900">No advisories match your filters</h2>
            <p class="mb-4 mt-1.5 text-sm text-slate-600">Try another title, category or publishing status.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
