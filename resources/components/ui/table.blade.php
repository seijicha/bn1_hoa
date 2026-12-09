@props([
    'headers' => [],
    'striped' => false,
    'hover' => true,
    'bordered' => false,
])

<div {{ $attributes->merge(['class' => 'w-full overflow-x-auto' . ($bordered ? ' rounded-xl border border-slate-200/80 bg-white shadow-xs' : '')]) }} data-table-wrapper>
    <table
        class="w-full min-w-full border-collapse text-sm text-left align-middle tabular-nums"
        data-table
        @if ($striped) data-striped="true" @endif
        @if ($hover) data-hover="true" @endif
    >
        @if (!empty($headers))
            <thead>
                <tr class="border-b border-slate-200/80 bg-slate-50/80">
                    @foreach ($headers as $header)
                        @php
                            $headerText = is_array($header) ? ($header['label'] ?? '') : $header;
                            $isAction = is_string($headerText) && in_array(strtolower(trim($headerText)), ['action', 'actions', 'status / action', 'status/action']);
                            $alignClass = match (is_array($header) ? ($header['align'] ?? null) : null) {
                                'center' => 'text-center',
                                'right' => 'text-right',
                                'left' => 'text-left',
                                default => $isAction ? 'text-right' : 'text-left',
                            };
                        @endphp
                        <th scope="col" class="px-3.5 py-3 text-slate-600 font-bold text-xs uppercase tracking-wider {{ $alignClass }} first:pl-4 sm:first:pl-5 last:pr-4 sm:last:pr-5 first:rounded-tl-xl last:rounded-tr-xl">
                            {{ $headerText }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody class="divide-y divide-slate-100 bg-white {{ $striped ? '*:even:bg-slate-50/60' : '' }} {{ $hover ? '*:hover:bg-slate-50/70' : '' }}">
            {{ $slot }}
        </tbody>
    </table>
</div>
