@props([
    'items' => [],
    'class' => '',
    'navClass' => '',
])

<div {{ $attributes->merge(['class' => "border-b border-slate-200 {$class}"]) }} data-ui-tabs>
    <nav class="flex items-center gap-6 sm:gap-8 overflow-x-auto -mb-px {{ $navClass }}" aria-label="Tabs">
        @if(!empty($items))
            @foreach($items as $item)
                @php
                    $isActive = !empty($item['active']);
                    $itemHref = $item['href'] ?? null;
                    $itemLabel = $item['label'] ?? '';
                    $itemCount = $item['count'] ?? null;
                    $itemIcon = $item['icon'] ?? null;

                    $activeClasses = $isActive
                        ? 'border-primary text-primary font-semibold'
                        : 'border-transparent text-slate-600 hover:text-slate-900 hover:border-slate-300 font-medium';
                    $badgeClasses = $isActive
                        ? 'bg-primary-light text-primary font-semibold'
                        : 'bg-slate-100 text-slate-600 font-medium group-hover:bg-slate-200 group-hover:text-slate-800';
                @endphp

                @if($itemHref)
                    <a
                        href="{{ $itemHref }}"
                        class="group inline-flex items-center gap-2 py-3 px-1 border-b-2 text-sm focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary transition-colors duration-150 no-underline whitespace-nowrap cursor-pointer select-none {{ $activeClasses }}"
                        @if($isActive) aria-current="page" @endif
                        @foreach($item['attributes'] ?? [] as $attrKey => $attrVal)
                            {{ $attrKey }}="{{ $attrVal }}"
                        @endforeach
                    >
                        @if($itemIcon)
                            <x-ui.icon :name="$itemIcon" :size="16" class="{{ $isActive ? 'text-primary' : 'text-slate-400 group-hover:text-slate-600' }}" />
                        @endif
                        <span>{{ $itemLabel }}</span>
                        @if($itemCount !== null)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs transition duration-150 {{ $badgeClasses }}">
                                {{ $itemCount }}
                            </span>
                        @endif
                    </a>
                @else
                    <button
                        type="button"
                        class="group inline-flex items-center gap-2 py-3 px-1 border-b-2 text-sm focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary transition-colors duration-150 bg-transparent border-0 border-b-2 whitespace-nowrap cursor-pointer select-none {{ $activeClasses }}"
                        aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                        @if(!empty($item['target'])) data-tab-target="{{ $item['target'] }}" @endif
                        @foreach($item['attributes'] ?? [] as $attrKey => $attrVal)
                            {{ $attrKey }}="{{ $attrVal }}"
                        @endforeach
                    >
                        @if($itemIcon)
                            <x-ui.icon :name="$itemIcon" :size="16" class="{{ $isActive ? 'text-primary' : 'text-slate-400 group-hover:text-slate-600' }}" />
                        @endif
                        <span>{{ $itemLabel }}</span>
                        @if($itemCount !== null)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs transition duration-150 {{ $badgeClasses }}">
                                {{ $itemCount }}
                            </span>
                        @endif
                    </button>
                @endif
            @endforeach
        @else
            {{ $slot }}
        @endif
    </nav>
</div>
