@props(['advisory' => null, 'content' => ''])

<x-ui.modal id="advisoryDetailsModal" title="Community advisory" size="lg" wire:ignore.self>
    @if ($advisory)
        <x-ui.badge :variant="$advisory->category === 'emergency' ? 'danger' : 'primary'">{{ $advisory->category_label }}</x-ui.badge>
        <h2 id="modalTitle" class="mb-3 mt-4 font-sans text-2xl sm:text-3xl font-bold tracking-tight leading-tight text-slate-900">{{ $advisory->title }}</h2>
        <p class="mb-6 text-xs sm:text-sm leading-relaxed text-slate-600">Reference {{ $advisory->reference_code }} · Posted {{ $advisory->formatted_date }} · {{ $advisory->issuing_office }}</p>
        <div class="whitespace-pre-line text-sm sm:text-base leading-relaxed text-slate-700">{{ $content }}</div>
        <x-commons.notice-box variant="primary">
            <dl class="m-0 space-y-3">
                @foreach (['Schedule' => $advisory->schedule_details, 'Affected areas' => $advisory->affected_areas, 'Issuing office' => $advisory->issuing_office] as $label => $value)
                    @if ($value)
                        <div wire:key="detail-{{ $loop->index }}" class="grid gap-1 sm:grid-cols-3 sm:gap-4">
                            <dt class="font-semibold">{{ $label }}</dt><dd class="m-0 sm:col-span-2">{{ $value }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
        </x-commons.notice-box>
    @endif
</x-ui.modal>
