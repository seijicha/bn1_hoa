@props([
    'resolutions',
])

<div data-resolution-table-wrapper class="w-full min-w-0 max-w-full overflow-x-auto">
    <x-ui.table
        :headers="[
            'Resolution & Series',
            'Title & Legislative Summary',
            'Classification',
            'Enactment & Meeting',
            'Status',
            'Actions',
        ]"
        :hover="true"
    >
        @forelse($resolutions as $resolution)
            @php
                $category = $resolution->category;
                $categoryLabel = $resolution->category_label;
                $status = $resolution->status;
                $statusLabel = $resolution->status_label;
                $meetingTypeLabel = $resolution->meeting_type_label;
                $adoptedDateFormatted = $resolution->adopted_at ? $resolution->adopted_at->format('M d, Y') : 'Not Yet Adopted';
                $effectiveDateFormatted = $resolution->effective_date ? $resolution->effective_date->format('M d, Y') : 'Immediate';
            @endphp

            <tr class="hover:bg-slate-50/70 transition duration-100" data-resolution-row="{{ $resolution->id }}">
                <!-- Resolution Number & Series -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-1">
                        <span class="font-mono text-slate-900 font-bold block text-xs tracking-tight">
                            {{ $resolution->resolution_number }}
                        </span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-3xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                            Series of {{ $resolution->series_year }}
                        </span>
                    </div>
                </td>

                <!-- Title & Legislative Summary -->
                <td class="px-4 py-3 text-xs max-w-xs md:max-w-sm">
                    <div class="space-y-1">
                        <h4 class="font-semibold text-slate-900 text-xs leading-snug line-clamp-2 m-0" title="{{ $resolution->title }}">
                            {{ $resolution->title }}
                        </h4>
                        <p class="text-slate-500 text-xs line-clamp-2 leading-relaxed m-0" title="{{ $resolution->summary }}">
                            {{ $resolution->summary }}
                        </p>
                    </div>
                </td>

                <!-- Classification Category Badge -->
                <td class="px-4 py-3 text-xs">
                    @if($category === 'policy')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $categoryLabel }}
                        </span>
                    @elseif($category === 'finance')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                            {{ $categoryLabel }}
                        </span>
                    @elseif($category === 'infrastructure')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $categoryLabel }}
                        </span>
                    @elseif($category === 'administrative')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">
                            {{ $categoryLabel }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                            {{ $categoryLabel }}
                        </span>
                    @endif
                </td>

                <!-- Enactment & Meeting Details -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-0.5">
                        <span class="text-slate-800 font-medium block text-xs truncate max-w-[170px]" title="{{ $meetingTypeLabel }}">
                            {{ $meetingTypeLabel }}
                        </span>
                        <div class="flex items-center gap-1 text-slate-400 text-xs">
                            <x-ui.icon name="calendar" :size="12" class="shrink-0" />
                            <span>{{ $adoptedDateFormatted }}</span>
                        </div>
                    </div>
                </td>

                <!-- Status Badge -->
                <td class="px-4 py-3 text-xs">
                    @if($status === 'approved')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Approved
                        </span>
                    @elseif($status === 'draft')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Draft
                        </span>
                    @elseif($status === 'repealed')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            Repealed
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            Archived
                        </span>
                    @endif
                </td>

                <!-- Dropdown Actions -->
                <td class="px-4 py-3 text-xs text-right whitespace-nowrap">
                    <div class="flex items-center justify-end">
                        <x-ui.dropdown variant="menu" align="right" class="w-52">
                            <x-slot:trigger>
                                <button
                                    type="button"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                    aria-label="Resolution actions"
                                >
                                    <x-ui.icon name="more-horizontal" :size="16" />
                                </button>
                            </x-slot:trigger>

                            <div class="p-1 space-y-0.5">
                                <!-- View Official Dossier -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="view-resolution"
                                    data-modal-target="#view-resolution-modal"
                                    data-id="{{ $resolution->id }}"
                                    data-number="{{ $resolution->resolution_number }}"
                                    data-title="{{ $resolution->title }}"
                                    data-year="{{ $resolution->series_year }}"
                                    data-category="{{ $category }}"
                                    data-category-label="{{ $categoryLabel }}"
                                    data-summary="{{ $resolution->summary }}"
                                    data-content="{{ htmlspecialchars($resolution->content, ENT_QUOTES) }}"
                                    data-status="{{ $status }}"
                                    data-status-label="{{ $statusLabel }}"
                                    data-meeting-type="{{ $resolution->meeting_type }}"
                                    data-meeting-type-label="{{ $meetingTypeLabel }}"
                                    data-voting-result="{{ $resolution->voting_result ?: 'N/A' }}"
                                    data-signatories="{{ $resolution->signatories ?: 'HOA Board of Directors' }}"
                                    data-adopted-date="{{ $adoptedDateFormatted }}"
                                    data-effective-date="{{ $effectiveDateFormatted }}"
                                    data-author="{{ $resolution->author?->name ?? 'Board Secretariat' }}"
                                >
                                    <x-ui.icon name="file-text" :size="14" class="text-slate-400" />
                                    <span>View Dossier</span>
                                </button>

                                <!-- Edit Resolution -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="edit-resolution"
                                    data-modal-target="#edit-resolution-modal"
                                    data-id="{{ $resolution->id }}"
                                    data-number="{{ $resolution->resolution_number }}"
                                    data-title="{{ $resolution->title }}"
                                    data-year="{{ $resolution->series_year }}"
                                    data-category="{{ $category }}"
                                    data-summary="{{ $resolution->summary }}"
                                    data-content="{{ htmlspecialchars($resolution->content, ENT_QUOTES) }}"
                                    data-status="{{ $status }}"
                                    data-meeting-type="{{ $resolution->meeting_type }}"
                                    data-voting-result="{{ $resolution->voting_result ?? '' }}"
                                    data-signatories="{{ $resolution->signatories ?? '' }}"
                                    data-adopted-at="{{ $resolution->adopted_at?->toDateString() ?? '' }}"
                                    data-effective-date="{{ $resolution->effective_date?->toDateString() ?? '' }}"
                                >
                                    <x-ui.icon name="edit-2" :size="14" class="text-slate-400" />
                                    <span>Edit Resolution</span>
                                </button>

                                <div class="my-1 border-t border-slate-100"></div>

                                <!-- Status Toggles -->
                                @if($status !== 'approved')
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-action="set-status"
                                        data-id="{{ $resolution->id }}"
                                        data-status="approved"
                                        data-number="{{ $resolution->resolution_number }}"
                                    >
                                        <x-ui.icon name="check-circle" :size="14" class="text-emerald-500" />
                                        <span>Mark as Approved</span>
                                    </button>
                                @endif

                                @if($status !== 'repealed')
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-action="set-status"
                                        data-id="{{ $resolution->id }}"
                                        data-status="repealed"
                                        data-number="{{ $resolution->resolution_number }}"
                                    >
                                        <x-ui.icon name="slash" :size="14" class="text-amber-500" />
                                        <span>Mark as Repealed</span>
                                    </button>
                                @endif

                                <div class="my-1 border-t border-slate-100"></div>

                                <!-- Delete Resolution -->
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-action="delete-resolution"
                                    data-modal-target="#delete-resolution-modal"
                                    data-id="{{ $resolution->id }}"
                                    data-number="{{ $resolution->resolution_number }}"
                                    data-title="{{ $resolution->title }}"
                                >
                                    <x-ui.icon name="trash-2" :size="14" class="text-red-500" />
                                    <span>Delete Record</span>
                                </button>
                            </div>
                        </x-ui.dropdown>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                    <div class="flex flex-col items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                            <x-ui.icon name="file-text" :size="24" />
                        </div>
                        <h5 class="text-sm font-semibold text-slate-900 m-0">No Board Resolutions Found</h5>
                        <p class="text-xs text-slate-500 mt-1 mb-4 max-w-sm">
                            No resolutions matched your current search criteria, year series, or classification filters.
                        </p>
                        <x-ui.button
                            type="button"
                            variant="primary"
                            size="sm"
                            icon="plus"
                            data-action="create-resolution"
                            data-modal-target="#create-resolution-modal"
                        >
                            Draft New Resolution
                        </x-ui.button>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-ui.table>

    <!-- Pagination Footer -->
    @if($resolutions->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/50">
            {{ $resolutions->links() }}
        </div>
    @endif
</div>
