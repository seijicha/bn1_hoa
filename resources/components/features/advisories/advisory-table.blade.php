@props(['advisories'])

<x-ui.table :headers="['Notice', 'Coverage & Schedule', 'Status & Priority', 'Issuer', 'Actions']" data-advisory-table-wrapper>
    @forelse ($advisories as $advisory)
        <tr wire:key="advisory-{{ $advisory->id }}">
            <td class="min-w-64 px-4 py-4">
                <p class="m-0 mb-1 text-xs text-slate-600">{{ $advisory->reference_code }} · {{ $advisory->category_label }}</p>
                <button type="button" wire:click="showAdvisory({{ $advisory->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $advisory->title }}</button>
                <p class="m-0 mt-2 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $advisory->summary }}</p>
            </td>
            <td class="min-w-44 px-4 py-4 text-sm text-slate-700">
                {{ $advisory->affected_areas }}
                <p class="m-0 mt-2 text-xs leading-relaxed text-slate-600">{{ $advisory->schedule_details ?: 'No schedule specified' }}</p>
            </td>
            <td class="min-w-36 px-4 py-4">
                <div class="flex flex-wrap gap-2">
                    <x-ui.badge :variant="match ($advisory->status) { 'published' => 'success', 'draft' => 'warning', default => 'neutral' }">{{ ucfirst($advisory->status) }}</x-ui.badge>
                    @if ($advisory->is_pinned)<x-ui.badge variant="info">Pinned</x-ui.badge>@endif
                    @if ($advisory->is_urgent)<x-ui.badge variant="danger">Urgent</x-ui.badge>@endif
                </div>
                @if ($advisory->published_at)<p class="m-0 mt-2 text-xs text-slate-600">{{ $advisory->published_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }} PHT</p>@endif
            </td>
            <td class="min-w-40 px-4 py-4 text-sm text-slate-700">{{ $advisory->issuing_office }}<p class="m-0 mt-2 text-xs text-slate-600">By {{ $advisory->author?->name ?? 'Unrecorded author' }}</p></td>
            <td class="px-4 py-4">
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="white" size="sm" icon="pencil" wire:click="editAdvisory({{ $advisory->id }})" aria-label="Edit {{ $advisory->title }}" />
                    <x-ui.dropdown align="right">
                        <x-slot:trigger><x-ui.button variant="white" size="sm" icon="ellipsis" aria-label="More actions for {{ $advisory->reference_code }}" /></x-slot:trigger>
                        <x-ui.button variant="white" class="w-full justify-start" icon="eye" wire:click="showAdvisory({{ $advisory->id }})" x-on:click="close(true)">View details</x-ui.button>
                        <x-ui.button variant="white" class="w-full justify-start" icon="pin" wire:click="togglePin({{ $advisory->id }})" x-on:click="close(true)">{{ $advisory->is_pinned ? 'Unpin notice' : 'Pin notice' }}</x-ui.button>
                        @foreach (['published' => 'Publish notice', 'draft' => 'Move to drafts', 'archived' => 'Archive notice'] as $status => $label)
                            @if ($advisory->status !== $status)<x-ui.button variant="white" class="w-full justify-start" wire:key="status-{{ $advisory->id }}-{{ $status }}" wire:click="confirmAdvisoryAction({{ $advisory->id }}, '{{ $status }}')" x-on:click="close(true)">{{ $label }}</x-ui.button>@endif
                        @endforeach
                        <x-ui.button variant="white" class="w-full justify-start" icon="trash-2" wire:click="confirmAdvisoryAction({{ $advisory->id }}, 'delete')" x-on:click="close(true)">Delete advisory</x-ui.button>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="px-6 py-14 text-center">
            <x-ui.icon name="megaphone" :size="28" class="mx-auto mb-3 text-slate-500" />
            <h2 class="m-0 text-base font-semibold text-slate-900">No advisories match your filters</h2>
            <p class="mb-4 mt-2 text-sm text-slate-600">Try another title, category or publishing status.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
