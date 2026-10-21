@props([
    'advisories',
])

<div data-advisory-table-wrapper class="w-full min-w-0 max-w-full overflow-x-auto">
    <x-ui.table
        :headers="[
            'Notice & Category',
            'Title & Summary',
            'Coverage & Schedule',
            'Status & Priority',
            'Issuer',
            'Actions',
        ]"
        :hover="true"
    >
        @forelse($advisories as $advisory)
            @php
                $categoryType = $advisory->category_type;
                $categoryLabel = $advisory->category_label;
                $isPinned = (bool) $advisory->is_pinned;
                $isUrgent = (bool) $advisory->is_urgent;
                $status = $advisory->status;
                $dateFormatted = $advisory->formatted_date;
                $publishedAtIso = $advisory->published_at?->format('Y-m-d\TH:i');
            @endphp

            <tr class="hover:bg-slate-50/70 transition duration-100" data-advisory-row="{{ $advisory->id }}">
                <!-- Notice Reference & Category -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-1">
                        <span class="font-mono text-slate-500 font-bold block text-xs tracking-tight">
                            {{ $advisory->reference_code }}
                        </span>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            @if($categoryType === 'emergency')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                    {{ $categoryLabel }}
                                </span>
                            @elseif(in_array($categoryType, ['security', 'maintenance', 'events']))
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-primary-light text-primary border border-emerald-200">
                                    {{ $categoryLabel }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $categoryLabel }}
                                </span>
                            @endif

                            @if($isUrgent)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-3xs font-bold uppercase bg-red-600 text-white tracking-wider">
                                    Urgent
                                </span>
                            @endif
                        </div>
                    </div>
                </td>

                <!-- Title & Summary -->
                <td class="px-4 py-3 text-xs max-w-xs md:max-w-sm">
                    <div class="space-y-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            @if($isPinned)
                                <span class="inline-flex items-center gap-1 text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded text-3xs font-bold uppercase tracking-wider">
                                    <x-ui.icon name="pin" :size="10" /> Pinned
                                </span>
                            @endif
                            <span class="font-bold text-slate-900 block truncate text-xs">{{ $advisory->title }}</span>
                        </div>
                        <p class="text-slate-500 text-xs line-clamp-2 m-0 leading-relaxed">
                            {{ $advisory->summary }}
                        </p>
                    </div>
                </td>

                <!-- Coverage & Schedule -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-1">
                        <div class="flex items-center gap-1 text-slate-700 font-medium text-xs">
                            <x-ui.icon name="map-pin" :size="12" class="text-slate-400 shrink-0" />
                            <span class="truncate max-w-[200px]" title="{{ $advisory->affected_areas }}">{{ $advisory->affected_areas }}</span>
                        </div>
                        @if($advisory->schedule_details)
                            <div class="flex items-center gap-1 text-slate-500 text-xs">
                                <x-ui.icon name="clock" :size="12" class="text-slate-400 shrink-0" />
                                <span class="truncate max-w-[200px]" title="{{ $advisory->schedule_details }}">{{ $advisory->schedule_details }}</span>
                            </div>
                        @else
                            <span class="text-slate-400 text-xs italic">No specific window</span>
                        @endif
                    </div>
                </td>

                <!-- Status & Priority -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-1">
                        @if($status === 'published')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Published
                            </span>
                        @elseif($status === 'draft')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Draft
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Archived
                            </span>
                        @endif

                        <span class="text-slate-400 block text-xs">
                            {{ $dateFormatted }}
                        </span>
                    </div>
                </td>

                <!-- Issuing Office & Author -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-0.5">
                        <span class="text-slate-800 font-semibold block text-xs truncate max-w-[180px]" title="{{ $advisory->issuing_office }}">
                            {{ $advisory->issuing_office }}
                        </span>
                        <span class="text-slate-400 block text-xs truncate max-w-[180px]">
                            By {{ $advisory->author?->name ?? 'System Admin' }}
                        </span>
                    </div>
                </td>

                <!-- Standardized Dropdown Actions -->
                <td class="px-4 py-3 text-xs text-right whitespace-nowrap">
                    <div class="flex items-center justify-end">
                        <x-ui.dropdown variant="menu" align="right" class="w-48">
                            <x-slot:trigger>
                                <button
                                    type="button"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                    aria-label="Advisory actions"
                                >
                                    <x-ui.icon name="more-horizontal" :size="16" />
                                </button>
                            </x-slot:trigger>

                            <div class="p-1 space-y-0.5">
                                <!-- View Notice Details -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="view-advisory"
                                    data-modal-target="#view-advisory-modal"
                                    data-id="{{ $advisory->id }}"
                                    data-ref="{{ $advisory->reference_code }}"
                                    data-title="{{ $advisory->title }}"
                                    data-category="{{ $categoryLabel }}"
                                    data-category-type="{{ $categoryType }}"
                                    data-date="{{ $dateFormatted }}"
                                    data-office="{{ $advisory->issuing_office }}"
                                    data-schedule="{{ $advisory->schedule_details ?: 'N/A' }}"
                                    data-affected="{{ $advisory->affected_areas }}"
                                    data-summary="{{ $advisory->summary }}"
                                    data-content="{{ htmlspecialchars($advisory->content, ENT_QUOTES) }}"
                                    data-is-pinned="{{ $isPinned ? '1' : '0' }}"
                                    data-is-urgent="{{ $isUrgent ? '1' : '0' }}"
                                    data-status="{{ $status }}"
                                >
                                    <x-ui.icon name="eye" :size="14" class="text-slate-400" />
                                    <span>View Notice</span>
                                </button>

                                <!-- Edit Advisory -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="edit-advisory"
                                    data-modal-target="#edit-advisory-modal"
                                    data-id="{{ $advisory->id }}"
                                    data-ref="{{ $advisory->reference_code }}"
                                    data-title="{{ $advisory->title }}"
                                    data-category="{{ $advisory->category }}"
                                    data-office="{{ $advisory->issuing_office }}"
                                    data-schedule="{{ $advisory->schedule_details }}"
                                    data-affected="{{ $advisory->affected_areas }}"
                                    data-summary="{{ $advisory->summary }}"
                                    data-content="{{ htmlspecialchars($advisory->content, ENT_QUOTES) }}"
                                    data-is-pinned="{{ $isPinned ? '1' : '0' }}"
                                    data-is-urgent="{{ $isUrgent ? '1' : '0' }}"
                                    data-status="{{ $status }}"
                                    data-published-at="{{ $publishedAtIso }}"
                                >
                                    <x-ui.icon name="edit-3" :size="14" class="text-blue-500" />
                                    <span>Edit Advisory</span>
                                </button>

                                <!-- Toggle Pin -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="toggle-pin-advisory"
                                    data-id="{{ $advisory->id }}"
                                    data-pinned="{{ $isPinned ? '1' : '0' }}"
                                >
                                    <x-ui.icon name="pin" :size="14" class="{{ $isPinned ? 'text-amber-500' : 'text-slate-400' }}" />
                                    <span>{{ $isPinned ? 'Unpin Notice' : 'Pin to Top' }}</span>
                                </button>

                                @if($status !== 'published')
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-action="set-status-advisory"
                                        data-id="{{ $advisory->id }}"
                                        data-status="published"
                                    >
                                        <x-ui.icon name="check-circle" :size="14" class="text-emerald-500" />
                                        <span>Publish Live</span>
                                    </button>
                                @endif

                                @if($status !== 'archived')
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-action="set-status-advisory"
                                        data-id="{{ $advisory->id }}"
                                        data-status="archived"
                                    >
                                        <x-ui.icon name="archive" :size="14" class="text-slate-400" />
                                        <span>Archive Notice</span>
                                    </button>
                                @endif

                                <div class="my-1 border-t border-slate-100"></div>

                                <!-- Delete Advisory -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="delete-advisory"
                                    data-modal-target="#delete-advisory-modal"
                                    data-id="{{ $advisory->id }}"
                                    data-title="{{ $advisory->title }}"
                                    data-ref="{{ $advisory->reference_code }}"
                                >
                                    <x-ui.icon name="trash-2" :size="14" class="text-red-500" />
                                    <span>Delete Advisory</span>
                                </button>
                            </div>
                        </x-ui.dropdown>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-4 py-12 text-center text-slate-500 text-xs">
                    <div class="max-w-sm mx-auto space-y-2">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                            <x-ui.icon name="megaphone" :size="20" />
                        </div>
                        <p class="font-bold text-slate-700 text-sm m-0">No advisories found</p>
                        <p class="text-slate-400 text-xs m-0">
                            No community notices match the current search filters or category.
                        </p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-ui.table>

    <!-- Pagination Wrapper -->
    @if($advisories->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/50">
            {{ $advisories->links() }}
        </div>
    @endif
</div>
