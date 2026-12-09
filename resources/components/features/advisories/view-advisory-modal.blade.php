@props(['advisory' => null])

<x-ui.modal id="view-advisory-modal" title="Advisory details" size="lg" wire:ignore.self>
    @if ($advisory)
        <article class="flex flex-col gap-4">
            <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
                <div class="flex flex-wrap items-center gap-2">
                    <code class="rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-slate-600 ring-1 ring-slate-200/80">{{ $advisory->reference_code }}</code>
                    <x-ui.badge variant="neutral">{{ $advisory->category_label }}</x-ui.badge>
                    <x-ui.badge :variant="$advisory->status === 'published' ? 'success' : ($advisory->status === 'draft' ? 'warning' : 'neutral')" :dot="$advisory->status !== 'archived'">{{ ucfirst($advisory->status) }}</x-ui.badge>
                    @if ($advisory->is_pinned)<x-ui.badge variant="info" icon="pin">Pinned</x-ui.badge>@endif
                    @if ($advisory->is_urgent)<x-ui.badge variant="danger" icon="triangle-alert">Urgent</x-ui.badge>@endif
                </div>
                <h2 class="m-0 font-display text-lg font-bold leading-snug tracking-tight text-slate-950 sm:text-xl">{{ $advisory->title }}</h2>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                        <x-ui.icon name="building-2" :size="13" class="text-slate-400" />
                        {{ $advisory->issuing_office }}
                    </span>
                    <span class="text-slate-300" aria-hidden="true">&middot;</span>
                    <span>Recorded by {{ $advisory->author?->name ?? 'Unrecorded author' }}</span>
                </div>
            </div>

            <div class="rounded-xl border border-primary/20 bg-primary-light/20 p-3.5">
                <p class="m-0 text-xs font-bold uppercase tracking-wider text-primary">Summary</p>
                <p class="m-0 mt-1 text-sm font-medium leading-relaxed text-slate-800">{{ $advisory->summary }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-slate-500">Affected areas</dt>
                        <dd class="m-0 mt-0.5 font-medium text-slate-900">{{ $advisory->affected_areas }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Schedule</dt>
                        <dd class="m-0 mt-0.5 font-medium text-slate-900">{{ $advisory->schedule_details ?: 'Not specified' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Published (Philippine time)</dt>
                        <dd class="m-0 mt-0.5 font-medium text-slate-900">{{ $advisory->published_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Not published' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Expiry (Philippine time)</dt>
                        <dd class="m-0 mt-0.5 font-medium text-slate-900">{{ $advisory->expires_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Not specified' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                <p class="m-0 mb-2 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-600">Full Notice &amp; Instructions</p>
                <div class="whitespace-pre-line break-words text-sm leading-relaxed text-slate-700">{{ $advisory->plain_content }}</div>
            </div>
        </article>
    @else
        <p class="m-0 text-sm text-slate-600">This advisory is no longer available. Close the dialog and refresh the list.</p>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
