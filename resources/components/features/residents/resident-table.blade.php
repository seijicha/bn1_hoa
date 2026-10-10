@props([
    'residents',
])

<div data-resident-table-wrapper class="w-full min-w-0 max-w-full overflow-x-auto">
    <x-ui.table
        :headers="[
            'Resident Profile',
            'Residency Type',
            'Property / Address in BN1',
            'Emergency Contact',
            'Standing & Status',
            'Actions',
        ]"
        :hover="true"
    >
        @forelse($residents as $resident)
            @php
                $residentInitial = strtoupper(substr($resident->name, 0, 1));
                $residencyType = $resident->residency_type ?? 'homeowner';
                $badgeVariant = match($residencyType) {
                    'homeowner' => 'emerald',
                    'tenant' => 'blue',
                    'dependent' => 'purple',
                    default => 'slate',
                };
                $badgeLabel = match($residencyType) {
                    'homeowner' => 'Homeowner',
                    'tenant' => 'Tenant',
                    'dependent' => 'Dependent',
                    default => 'Resident',
                };
                $isVerified = ! is_null($resident->email_verified_at);
                $createdAtFormatted = $resident->created_at ? $resident->created_at->timezone('Asia/Manila')->format('M j, Y') : 'N/A';
                $moveInDateFormatted = $resident->move_in_date ? $resident->move_in_date->format('M j, Y') : 'N/A';
                $moveInRaw = $resident->move_in_date ? $resident->move_in_date->format('Y-m-d') : '';
            @endphp
            <tr class="transition duration-100 hover:bg-slate-50/70" data-resident-row="{{ $resident->id }}">
                <!-- Resident Identity & Contact -->
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary font-bold text-sm flex items-center justify-center border border-primary/20 shrink-0 font-display">
                            {{ $residentInitial }}
                        </div>
                        <div class="flex flex-col min-w-0">
                            <button
                                type="button"
                                class="font-semibold text-slate-900 text-sm hover:text-primary text-left border-0 bg-transparent p-0 cursor-pointer truncate"
                                data-modal-target="#view-resident-modal"
                                data-action="view-resident"
                                data-resident-name-display
                                data-resident-id="{{ $resident->id }}"
                                data-resident-name="{{ $resident->name }}"
                                data-resident-username="{{ $resident->username }}"
                                data-resident-email="{{ $resident->email }}"
                                data-resident-mobile="{{ $resident->mobile_number }}"
                                data-resident-type="{{ $residencyType }}"
                                data-resident-type-label="{{ $badgeLabel }}"
                                data-resident-house="{{ $resident->house_no }}"
                                data-resident-street="{{ $resident->street_name }}"
                                data-resident-full-address="{{ $resident->formattedAddress() }}"
                                data-resident-emergency-name="{{ $resident->emergency_contact_name }}"
                                data-resident-emergency-phone="{{ $resident->emergency_contact_phone }}"
                                data-resident-move-in="{{ $moveInDateFormatted }}"
                                data-resident-move-in-raw="{{ $moveInRaw }}"
                                data-resident-active="{{ $resident->is_active ? '1' : '0' }}"
                                data-resident-verified="{{ $isVerified ? '1' : '0' }}"
                                data-resident-created="{{ $createdAtFormatted }}"
                                data-resident-avatar="{{ $residentInitial }}"
                            >
                                {{ $resident->name }}
                            </button>
                            <div class="flex items-center gap-2 text-xs text-slate-500 mt-0.5">
                                @if($resident->username)
                                    <span class="font-medium text-slate-600">&#64;{{ $resident->username }}</span>
                                    <span>&bull;</span>
                                @endif
                                <span class="truncate">{{ $resident->email }}</span>
                            </div>
                            @if($resident->mobile_number)
                                <span class="text-xs text-slate-400 font-mono mt-0.5">{{ $resident->mobile_number }}</span>
                            @endif
                        </div>
                    </div>
                </td>

                <!-- Residency Classification Badge -->
                <td class="px-3.5 py-3.5">
                    <x-ui.badge :variant="$badgeVariant" size="sm">
                        {{ $badgeLabel }}
                    </x-ui.badge>
                </td>

                <!-- Property / Address in BN1 -->
                <td class="px-3.5 py-3.5 text-xs text-slate-700">
                    <div class="font-semibold text-slate-900">
                        {{ $resident->house_no ?: 'Lot Unassigned' }}
                    </div>
                    <div class="text-slate-500 mt-0.5">
                        {{ $resident->street_name ?: 'Bagong Nayon 1' }}
                    </div>
                </td>

                <!-- Emergency Contact -->
                <td class="px-3.5 py-3.5 text-xs text-slate-600">
                    @if($resident->emergency_contact_name)
                        <div class="font-medium text-slate-800">{{ $resident->emergency_contact_name }}</div>
                        @if($resident->emergency_contact_phone)
                            <div class="text-slate-400 font-mono mt-0.5">{{ $resident->emergency_contact_phone }}</div>
                        @endif
                    @else
                        <span class="text-slate-400 italic">No contact specified</span>
                    @endif
                </td>

                <!-- Status & Verification -->
                <td class="px-3.5 py-3.5" data-resident-status-cell>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $resident->is_active ? 'text-emerald-700' : 'text-slate-500' }}" data-resident-status-wrapper>
                                <span class="w-2 h-2 rounded-full {{ $resident->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}" data-resident-status-dot></span>
                                <span data-resident-status-text>{{ $resident->is_active ? 'Active' : 'Suspended' }}</span>
                            </span>

                            <form action="{{ route('api.residents.toggle-status', $resident) }}" method="POST" class="inline m-0" data-resident-status-toggle-form>
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="p-1 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition duration-150 cursor-pointer border-0 bg-transparent"
                                    title="{{ $resident->is_active ? 'Click to deactivate resident account' : 'Click to activate resident account' }}"
                                    data-resident-status-toggle-btn
                                >
                                    <x-ui.icon name="power" :size="13" class="{{ $resident->is_active ? 'text-emerald-600' : 'text-slate-400' }}" />
                                </button>
                            </form>
                        </div>

                        <div data-resident-verification-wrapper>
                            @if($isVerified)
                                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700" data-resident-verification-badge>
                                    <x-ui.icon name="check-circle" :size="12" class="text-emerald-600" />
                                    Verified
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-amber-700" data-resident-verification-badge>
                                    <x-ui.icon name="clock" :size="12" class="text-amber-600" />
                                    Unverified
                                </span>
                            @endif
                        </div>
                    </div>
                </td>

                <!-- Actions Menu -->
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end">
                        <x-ui.dropdown align="right" width="w-44">
                            <x-slot:trigger>
                                <button
                                    type="button"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                    aria-label="Resident actions"
                                >
                                    <x-ui.icon name="more-horizontal" :size="16" />
                                </button>
                            </x-slot:trigger>

                            <div class="p-1 space-y-0.5">
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-modal-target="#view-resident-modal"
                                    data-action="view-resident"
                                    data-resident-id="{{ $resident->id }}"
                                    data-resident-name="{{ $resident->name }}"
                                    data-resident-username="{{ $resident->username }}"
                                    data-resident-email="{{ $resident->email }}"
                                    data-resident-mobile="{{ $resident->mobile_number }}"
                                    data-resident-type="{{ $residencyType }}"
                                    data-resident-type-label="{{ $badgeLabel }}"
                                    data-resident-house="{{ $resident->house_no }}"
                                    data-resident-street="{{ $resident->street_name }}"
                                    data-resident-full-address="{{ $resident->formattedAddress() }}"
                                    data-resident-emergency-name="{{ $resident->emergency_contact_name }}"
                                    data-resident-emergency-phone="{{ $resident->emergency_contact_phone }}"
                                    data-resident-move-in="{{ $moveInDateFormatted }}"
                                    data-resident-move-in-raw="{{ $moveInRaw }}"
                                    data-resident-active="{{ $resident->is_active ? '1' : '0' }}"
                                    data-resident-verified="{{ $isVerified ? '1' : '0' }}"
                                    data-resident-created="{{ $createdAtFormatted }}"
                                    data-resident-avatar="{{ $residentInitial }}"
                                >
                                    <x-ui.icon name="user" :size="14" class="text-slate-400" />
                                    <span>View Profile</span>
                                </button>

                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-modal-target="#edit-resident-modal"
                                    data-action="edit-resident"
                                    data-resident-id="{{ $resident->id }}"
                                    data-resident-name="{{ $resident->name }}"
                                    data-resident-username="{{ $resident->username }}"
                                    data-resident-email="{{ $resident->email }}"
                                    data-resident-mobile="{{ $resident->mobile_number }}"
                                    data-resident-type="{{ $residencyType }}"
                                    data-resident-house="{{ $resident->house_no }}"
                                    data-resident-street="{{ $resident->street_name }}"
                                    data-resident-emergency-name="{{ $resident->emergency_contact_name }}"
                                    data-resident-emergency-phone="{{ $resident->emergency_contact_phone }}"
                                    data-resident-move-in-raw="{{ $moveInRaw }}"
                                    data-resident-active="{{ $resident->is_active ? '1' : '0' }}"
                                    data-resident-verified="{{ $isVerified ? '1' : '0' }}"
                                >
                                    <x-ui.icon name="edit-3" :size="14" class="text-slate-400" />
                                    <span>Edit Details</span>
                                </button>

                                <div class="my-1 border-t border-slate-100"></div>

                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-modal-target="#delete-resident-modal"
                                    data-action="delete-resident"
                                    data-resident-id="{{ $resident->id }}"
                                    data-resident-name="{{ $resident->name }}"
                                >
                                    <x-ui.icon name="trash-2" :size="14" class="text-red-500" />
                                    <span>Delete Account</span>
                                </button>
                            </div>
                        </x-ui.dropdown>
                    </div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto text-slate-400">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mb-3 text-slate-400">
                            <x-ui.icon name="users" :size="24" />
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 m-0 font-display">No Residents Found</h4>
                        <p class="text-xs text-slate-500 mt-1 mb-4">
                            No resident profiles match the specified filters or search keywords.
                        </p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-ui.table>

    <!-- Pagination Footer -->
    <div class="px-4 sm:px-6 py-4 border-t border-slate-200 bg-slate-50/50">
        {{ $residents->links() }}
    </div>
</div>
