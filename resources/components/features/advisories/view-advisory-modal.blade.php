@props(['advisory' => null])

<x-ui.modal id="view-advisory-modal" title="Advisory details" size="lg" wire:ignore.self>
    @if ($advisory)
        <article class="space-y-5">
            <div>
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <x-ui.badge variant="neutral">{{ $advisory->category_label }}</x-ui.badge>
                    <x-ui.badge :variant="$advisory->status === 'published' ? 'success' : 'neutral'">{{ ucfirst($advisory->status) }}</x-ui.badge>
                    @if ($advisory->is_pinned)<x-ui.badge variant="info">Pinned</x-ui.badge>@endif
                    @if ($advisory->is_urgent)<x-ui.badge variant="danger">Urgent</x-ui.badge>@endif
                </div>
                <h2 class="m-0 text-xl font-bold leading-snug tracking-tight text-slate-950">{{ $advisory->title }}</h2>
                <p class="mb-0 mt-2 text-xs text-slate-600">{{ $advisory->reference_code }} · {{ $advisory->issuing_office }}</p>
            </div>
            <p class="m-0 text-sm font-medium leading-relaxed text-slate-800">{{ $advisory->summary }}</p>
            <dl class="grid grid-cols-1 gap-4 border-y border-slate-200 py-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs font-semibold text-slate-600">Affected areas</dt><dd class="m-0 mt-1 text-slate-900">{{ $advisory->affected_areas }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-600">Schedule</dt><dd class="m-0 mt-1 text-slate-900">{{ $advisory->schedule_details ?: 'Not specified' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-600">Published (Philippine time)</dt><dd class="m-0 mt-1 text-slate-900">{{ $advisory->published_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Not published' }}</dd></div>
                <div><dt class="text-xs font-semibold text-slate-600">Expiry (Philippine time)</dt><dd class="m-0 mt-1 text-slate-900">{{ $advisory->expires_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Not specified' }}</dd></div>
            </dl>
            <div class="whitespace-pre-line break-words text-sm leading-relaxed text-slate-700">{{ $advisory->plain_content }}</div>
            <p class="m-0 text-xs text-slate-600">Recorded by {{ $advisory->author?->name ?? 'Unrecorded author' }}</p>
        </article>
    @else
        <p class="text-sm text-slate-600">This advisory is no longer available. Close the dialog and refresh the list.</p>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
