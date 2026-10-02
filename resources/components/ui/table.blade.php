@props([
    'headers' => [],
    'striped' => true,
    'hover' => true,
])

<div {{ $attributes->merge(['class' => 'w-full overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm']) }} data-table-wrapper>
    <table
        class="w-full border-collapse text-sm text-left"
        data-table
        @if ($striped) data-striped="true" @endif
        @if ($hover) data-hover="true" @endif
    >
        @if (!empty($headers))
            <thead>
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="bg-slate-50 text-slate-700 font-bold px-4 py-3 border-b-2 border-slate-200 whitespace-nowrap text-xs uppercase tracking-wider">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody class="divide-y divide-slate-100">
            {{ $slot }}
        </tbody>
    </table>
</div>
