@props(['logs'])

<x-ui.table :headers="['Timestamp', 'Actor', 'Module / Event', 'Activity Description', 'IP & Device']" x-data="{ openDevice: {} }">
    @forelse ($logs as $log)
        @php
            $actorName = $log->user_name ?: 'System';
            $actorInitial = mb_strtoupper(mb_substr($actorName, 0, 1));
            $moduleVariant = match ($log->module) {
                'Authentication' => 'success',
                'Security', 'Verifications' => 'warning',
                'Residents', 'Households' => 'info',
                default => 'brand',
            };
            $hasChanges = !empty($log->old_values) || !empty($log->new_values);
            $changeKeys = $hasChanges ? array_values(array_unique(array_merge(array_keys($log->old_values ?? []), array_keys($log->new_values ?? [])))) : [];
        @endphp
        <tr wire:key="audit-{{ $log->id }}" data-audit-row="{{ $log->id }}">
            <td class="whitespace-nowrap py-3 pl-4 pr-3.5 align-middle text-xs sm:pl-5">
                <time datetime="{{ $log->created_at->toIso8601String() }}" class="block font-semibold text-slate-900 tabular-nums">
                    {{ $log->created_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }}
                </time>
                <span class="mt-0.5 inline-flex items-center gap-1 text-slate-500">
                    <x-ui.icon name="clock" :size="12" class="shrink-0 text-slate-400" />
                    <span>{{ $log->created_at->diffForHumans() }}</span>
                </span>
            </td>

            <td class="whitespace-nowrap px-3.5 py-3 align-middle">
                <div class="flex items-center gap-2.5">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full {{ $log->user_name ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-600' }} text-xs font-bold" aria-hidden="true">
                        {{ $actorInitial }}
                    </span>
                    <div class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-slate-900">{{ $actorName }}</span>
                        <span class="block text-xs capitalize text-slate-500">{{ str_replace('_', ' ', $log->user_role ?? 'Guest') }}</span>
                    </div>
                </div>
            </td>

            <td class="whitespace-nowrap px-3.5 py-3 align-middle">
                <div class="flex flex-col items-start gap-1">
                    <x-ui.badge :variant="$moduleVariant">{{ $log->module }}</x-ui.badge>
                    <code class="inline-block whitespace-nowrap rounded border border-slate-200/80 bg-slate-100/80 px-1.5 py-0.5 font-mono text-xs font-medium text-slate-700">{{ $log->action }}</code>
                </div>
            </td>

            <td class="w-full min-w-64 px-3.5 py-3 align-middle">
                <p class="m-0 text-sm leading-relaxed text-slate-700">{{ $log->description }}</p>

                @if ($hasChanges && count($changeKeys))
                    <details class="mt-1.5 text-xs text-slate-600">
                        <summary class="inline-flex cursor-pointer items-center gap-1 rounded font-semibold text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">
                            <span>Recorded changes ({{ count($changeKeys) }})</span>
                        </summary>
                        <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 rounded-lg border border-slate-200/80 bg-slate-50/80 px-3 py-2 font-mono text-xs">
                            @foreach ($changeKeys as $key)
                                @php
                                    $oldVal = $log->old_values[$key] ?? null;
                                    $newVal = $log->new_values[$key] ?? null;
                                    $formatVal = fn ($v) => is_bool($v) ? ($v ? 'true' : 'false') : (is_array($v) ? json_encode($v) : ($v === null || $v === '' ? '—' : (string) $v));
                                @endphp
                                <div class="inline-flex items-baseline gap-1.5">
                                    <span class="font-semibold text-slate-800">{{ $key }}:</span>
                                    @if (array_key_exists($key, $log->old_values ?? []))
                                        <span class="rounded bg-red-50 px-1.5 py-0.5 text-red-700 line-through">{{ $formatVal($oldVal) }}</span>
                                    @endif
                                    @if (array_key_exists($key, $log->old_values ?? []) && array_key_exists($key, $log->new_values ?? []))
                                        <span class="text-slate-400">&rarr;</span>
                                    @endif
                                    @if (array_key_exists($key, $log->new_values ?? []))
                                        <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-800">{{ $formatVal($newVal) }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </details>
                @endif
            </td>

            <td class="whitespace-nowrap py-3 pl-3.5 pr-4 align-middle text-xs sm:pr-5">
                <div class="flex flex-col items-start gap-1">
                    @if ($log->ip_address)
                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded border border-slate-200/80 bg-slate-50 px-2 py-0.5 font-mono font-medium text-slate-700">
                            <x-ui.icon name="globe" :size="12" class="shrink-0 text-slate-400" />
                            <span>{{ $log->ip_address }}</span>
                        </span>
                    @else
                        <span class="whitespace-nowrap text-slate-500">Not recorded</span>
                    @endif

                    @if ($log->user_agent)
                        <button
                            type="button"
                            x-on:click="openDevice[{{ $log->id }}] = !openDevice[{{ $log->id }}]"
                            x-bind:aria-expanded="Boolean(openDevice[{{ $log->id }}])"
                            aria-controls="audit-device-{{ $log->id }}"
                            class="inline-flex cursor-pointer items-center gap-1 rounded border-0 bg-transparent p-0 text-xs font-medium text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary"
                            data-device-toggle="{{ $log->id }}"
                        >
                            <span>Device details</span>
                            <x-ui.icon name="chevron-down" :size="12" class="shrink-0 transition-transform duration-150" x-bind:class="{ 'rotate-180': openDevice[{{ $log->id }}] }" />
                        </button>
                    @endif
                </div>
            </td>
        </tr>

        @if ($log->user_agent)
            <tr id="audit-device-{{ $log->id }}" wire:key="audit-device-{{ $log->id }}" x-show="openDevice[{{ $log->id }}]" x-cloak class="bg-slate-50/90">
                <td colspan="5" class="px-4 py-2.5 text-xs text-slate-600 sm:px-5">
                    <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap">
                        <span class="inline-flex shrink-0 items-center gap-1.5 font-semibold text-slate-700">
                            <x-ui.icon name="monitor" :size="13" class="shrink-0 text-primary" />
                            <span>Device details:</span>
                        </span>
                        <code class="font-mono text-xs text-slate-600">{{ $log->user_agent }}</code>
                    </div>
                </td>
            </tr>
        @endif
    @empty
        <tr>
            <td colspan="5" class="px-6 py-14 text-center">
                <x-ui.icon name="search-x" :size="28" class="mx-auto mb-3 text-slate-500" />
                <h2 class="m-0 text-base font-semibold text-slate-900">No audit events found</h2>
                <p class="mb-4 mt-2 text-sm text-slate-600">Try another keyword or clear your filters.</p>
                <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
            </td>
        </tr>
    @endforelse
</x-ui.table>
