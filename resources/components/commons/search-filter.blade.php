@props([
    'searchId' => 'search',
    'searchName' => 'search',
    'placeholder' => 'Search by keyword...',
    'countBadge' => null,
    'countId' => null,
    'filterGroupId' => null,
    'categories' => [],
])

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 mb-10 sm:mb-12 shadow-sm']) }}>
    <!-- Search Bar Row -->
    <div class="w-full mb-5">
        <x-ui.input
            :name="$searchName"
            :id="$searchId"
            type="text"
            icon="search"
            :placeholder="$placeholder"
            :suffixText="$countBadge"
            :suffixId="$countId"
            wrapperClass="m-0"
        />
    </div>

    @if(!empty($categories))
        <!-- Category Filter Pills -->
        <div class="flex flex-wrap gap-2.5 items-center" @if($filterGroupId) id="{{ $filterGroupId }}" @endif>
            @foreach($categories as $category)
                <x-commons.filter-pill
                    :label="$category['label']"
                    :category="$category['category'] ?? $category['value'] ?? strtolower($category['label'])"
                    :active="$category['active'] ?? false"
                />
            @endforeach
        </div>
    @else
        {{ $slot }}
    @endif
</div>
