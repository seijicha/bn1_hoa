@props([
    'users',
    'metrics' => [],
    'roles' => null,
])

@php
    $roles = $roles ?? \App\Models\Role::all();
    $currentRole = request('role');
    $currentStatus = request('status');
    $isAllActive = (empty($currentRole) || $currentRole === 'all') && $currentStatus !== 'inactive';

    $tabItems = [
        [
            'label' => 'All Users',
            'count' => $metrics['all'] ?? $metrics['total'] ?? $users->total(),
            'href' => route('admin.users.index', array_filter(array_merge(request()->except(['page']), ['role' => null, 'status' => null]))),
            'active' => $isAllActive,
        ],
    ];

    foreach ($roles as $r) {
        $tabItems[] = [
            'label' => $r->display_name,
            'count' => $metrics[$r->name] ?? 0,
            'href' => route('admin.users.index', array_filter(array_merge(request()->except(['page']), ['role' => $r->name, 'status' => null]))),
            'active' => $currentRole === $r->name && $currentStatus !== 'inactive',
        ];
    }

    $tabItems[] = [
        'label' => 'Archived / Suspended',
        'count' => $metrics['inactive'] ?? 0,
        'href' => route('admin.users.index', array_filter(array_merge(request()->except(['page', 'role']), ['status' => 'inactive']))),
        'active' => $currentStatus === 'inactive',
    ];
@endphp

<div class="space-y-6" data-users-module>
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">User Accounts Management</h1>
            <p class="text-sm text-slate-500 mt-1 mb-0">
                Oversee portal accounts, assign operational roles, manage security credentials, and control resident access.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <x-ui.button
                type="button"
                variant="primary"
                size="md"
                icon="user-plus"
                data-modal-target="#create-user-modal"
            >
                Add New User
            </x-ui.button>
        </div>
    </div>

    <!-- Role Filter Tabs (Dynamically Generated from Database Roles) -->
    <x-ui.tabs :items="$tabItems" />

    <!-- Search & Filter Controls Component -->
    <x-commons.search-filter
        :action="route('admin.users.index')"
        searchName="q"
        :searchValue="request('q')"
        placeholder="Search name, username, email, phone, street..."
        :resetUrl="route('admin.users.index')"
    >
        <x-slot:filters>
            @if(request()->filled('role') && request('role') !== 'all')
                <input type="hidden" name="role" value="{{ request('role') }}" />
            @endif

            <!-- Status Filter Select -->
            <div class="w-full sm:w-56">
                <x-ui.select name="status" :value="request('status', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                </x-ui.select>
            </div>
        </x-slot:filters>
    </x-commons.search-filter>

    <!-- Users Table Card -->
    <x-ui.card class="p-0 shadow-xs">
        <x-ui.table

            :headers="[
                'User Account',
                'Role',
                'Residence / Location',
                'Account Status',
                'Last Activity',
                'Actions',
            ]"
            :hover="true"
        >
            @forelse($users as $user)
                @php
                    $roleObj = $roles->firstWhere('name', $user->role);
                    $displayName = $roleObj?->display_name ?? ucfirst($user->role);
                    $lastLoginStr = $user->last_login_at ? $user->last_login_at->timezone('Asia/Manila')->format('M j, Y — h:i A') : 'Never logged in';
                    $userInitial = strtoupper(substr($user->name, 0, 1));
                @endphp
                <tr class="transition duration-100 hover:bg-slate-50/70" data-user-row="{{ $user->id }}">
                    <!-- User Account Details -->
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 font-bold text-sm flex items-center justify-center border border-slate-200 shrink-0">
                                {{ $userInitial }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <button
                                    type="button"
                                    class="font-semibold text-slate-900 text-sm hover:text-primary text-left border-0 bg-transparent p-0 cursor-pointer truncate"
                                    data-view-user
                                    data-user-name-display
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}"
                                    data-user-username="{{ $user->username }}"
                                    data-user-email="{{ $user->email }}"
                                    data-user-phone="{{ $user->mobile_number }}"
                                    data-user-role="{{ $user->role }}"
                                    data-user-role-label="{{ $displayName }}"
                                    data-user-residency="{{ $user->residency_type ?: 'homeowner' }}"
                                    data-user-residency-label="{{ $user->residencyTypeLabel() }}"
                                    data-user-house="{{ $user->house_no }}"
                                    data-user-street="{{ $user->street_name }}"
                                    data-user-emergency-name="{{ $user->emergency_contact_name }}"
                                    data-user-emergency-phone="{{ $user->emergency_contact_phone }}"
                                    data-user-move-in-date="{{ $user->move_in_date ? $user->move_in_date->format('Y-m-d') : '' }}"
                                    data-user-move-in-display="{{ $user->move_in_date ? $user->move_in_date->format('M j, Y') : 'N/A' }}"
                                    data-user-active="{{ $user->is_active ? '1' : '0' }}"
                                    data-user-last-login="{{ $lastLoginStr }}"
                                    data-user-avatar="{{ $userInitial }}"
                                >
                                    {{ $user->name }}
                                </button>
                                <div class="flex items-center gap-2 text-xs text-slate-500 mt-0.5">
                                    @if($user->username)
                                        <span class="font-medium text-slate-600">&#64;{{ $user->username }}</span>
                                        <span>&bull;</span>
                                    @endif
                                    <span class="truncate">{{ $user->email }}</span>
                                </div>
                                @if($user->mobile_number)
                                    <span class="text-xs text-slate-400 font-mono mt-0.5">{{ $user->mobile_number }}</span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- System Role (Clean Plain Text Role Only) -->
                    <td class="px-3.5 py-3.5">
                        <span class="text-xs font-medium text-slate-800">{{ $displayName }}</span>
                    </td>

                    <!-- Residence / Location -->
                    <td class="px-3.5 py-3.5 text-xs text-slate-600">
                        @if($user->isResident() && ($user->house_no || $user->street_name))
                            <div class="font-medium text-slate-800">
                                @if($user->house_no) House #{{ $user->house_no }}, @endif
                                {{ $user->street_name }}
                            </div>
                            <span class="text-slate-400 text-xs">Brgy. Bagong Nayon 1</span>
                        @elseif($user->isAdmin())
                            <span class="inline-flex items-center gap-1 text-slate-500 font-medium">
                                <x-ui.icon name="briefcase" :size="13" class="text-slate-400" />
                                HOA Admin Office
                            </span>
                        @elseif($user->isGuard())
                            <span class="inline-flex items-center gap-1 text-slate-500 font-medium">
                                <x-ui.icon name="shield" :size="13" class="text-slate-400" />
                                Gate & Security Kiosk
                            </span>
                        @else
                            <span class="text-slate-400 italic">No address linked</span>
                        @endif
                    </td>

                    <!-- Account Status & Inline Toggle (Text & Dot without Badges) -->
                    <td class="px-3.5 py-3.5" data-user-status-cell>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $user->is_active ? 'text-emerald-700' : 'text-slate-500' }}" data-user-status-wrapper>
                                <span class="w-2 h-2 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}" data-user-status-dot></span>
                                <span data-user-status-text>{{ $user->is_active ? 'Active' : 'Suspended' }}</span>
                            </span>

                            @if($user->id !== auth()->id())
                                <form action="{{ route('api.users.toggle-status', $user) }}" method="POST" class="inline m-0" data-user-status-toggle-form>
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="p-1 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition duration-150 cursor-pointer border-0 bg-transparent"
                                        title="{{ $user->is_active ? 'Click to deactivate account' : 'Click to activate account' }}"
                                        data-user-status-toggle-btn
                                    >
                                        <x-ui.icon name="power" :size="13" class="{{ $user->is_active ? 'text-emerald-600' : 'text-slate-400' }}" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>

                    <!-- Last Activity -->
                    <td class="px-3.5 py-3.5 text-xs text-slate-500">
                        @if($user->last_login_at)
                            <div class="font-medium text-slate-700">
                                {{ $user->last_login_at->timezone('Asia/Manila')->format('M j, Y') }}
                            </div>
                            <span class="text-slate-400 text-xs">
                                {{ $user->last_login_at->timezone('Asia/Manila')->format('h:i A') }}
                                @if($user->last_login_ip) &bull; {{ $user->last_login_ip }} @endif
                            </span>
                        @else
                            <span class="text-slate-400 italic">Never logged in</span>
                        @endif
                    </td>

                    <!-- Actions Dropdown / Menu -->
                    <td class="px-4 py-3.5 text-right">
                        <div class="flex items-center justify-end">
                            <x-ui.dropdown align="right" width="w-44">
                                <x-slot:trigger>
                                    <button
                                        type="button"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                        aria-label="User actions"
                                    >
                                        <x-ui.icon name="more-horizontal" :size="16" />
                                    </button>
                                </x-slot:trigger>

                                <div class="p-1 space-y-0.5">

                                <button
                                    type="button"
                                    class="w-full flex items-center px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-view-user
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}"
                                    data-user-username="{{ $user->username }}"
                                    data-user-email="{{ $user->email }}"
                                    data-user-phone="{{ $user->mobile_number }}"
                                    data-user-role="{{ $user->role }}"
                                    data-user-role-label="{{ $displayName }}"
                                    data-user-residency="{{ $user->residency_type ?: 'homeowner' }}"
                                    data-user-residency-label="{{ $user->residencyTypeLabel() }}"
                                    data-user-house="{{ $user->house_no }}"
                                    data-user-street="{{ $user->street_name }}"
                                    data-user-emergency-name="{{ $user->emergency_contact_name }}"
                                    data-user-emergency-phone="{{ $user->emergency_contact_phone }}"
                                    data-user-move-in-date="{{ $user->move_in_date ? $user->move_in_date->format('Y-m-d') : '' }}"
                                    data-user-move-in-display="{{ $user->move_in_date ? $user->move_in_date->format('M j, Y') : 'N/A' }}"
                                    data-user-active="{{ $user->is_active ? '1' : '0' }}"
                                    data-user-last-login="{{ $lastLoginStr }}"
                                    data-user-avatar="{{ $userInitial }}"
                                >
                                    <span>View Profile</span>
                                </button>

                                <button
                                    type="button"
                                    class="w-full flex items-center px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-edit-user
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}"
                                    data-user-username="{{ $user->username }}"
                                    data-user-email="{{ $user->email }}"
                                    data-user-phone="{{ $user->mobile_number }}"
                                    data-user-role="{{ $user->role }}"
                                    data-user-role-label="{{ $displayName }}"
                                    data-user-residency="{{ $user->residency_type ?: 'homeowner' }}"
                                    data-user-residency-label="{{ $user->residencyTypeLabel() }}"
                                    data-user-house="{{ $user->house_no }}"
                                    data-user-street="{{ $user->street_name }}"
                                    data-user-emergency-name="{{ $user->emergency_contact_name }}"
                                    data-user-emergency-phone="{{ $user->emergency_contact_phone }}"
                                    data-user-move-in-date="{{ $user->move_in_date ? $user->move_in_date->format('Y-m-d') : '' }}"
                                    data-user-move-in-display="{{ $user->move_in_date ? $user->move_in_date->format('M j, Y') : 'N/A' }}"
                                    data-user-active="{{ $user->is_active ? '1' : '0' }}"
                                    data-user-avatar="{{ $userInitial }}"
                                    data-update-url="{{ route('api.users.update', $user) }}"
                                >
                                    <span>Edit Details</span>
                                </button>

                                @if($user->id !== auth()->id())
                                    <div class="border-t border-slate-100 my-1"></div>
                                    <button
                                        type="button"
                                        class="w-full flex items-center px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-delete-user
                                        data-user-name="{{ $user->name }}"
                                        data-delete-url="{{ route('api.users.destroy', $user) }}"
                                    >
                                        <span>Delete Account</span>
                                    </button>
                                @endif
                            </div>
                        </x-ui.dropdown>
                    </div>
                </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-slate-500">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                <x-ui.icon name="users" :size="24" />
                            </div>
                            <p class="text-sm font-semibold text-slate-800 m-0">No users found</p>
                            <p class="text-xs text-slate-500 m-0 max-w-sm">
                                No user accounts match your search or filter parameters. Try clearing the filter options.
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-ui.table>

        <!-- Pagination Section -->
        <div class="px-4 sm:px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $users->links() }}
        </div>
    </x-ui.card>
</div>

<!-- ========================================== -->
<!-- MODALS (CODESPLIT DEDICATED COMPONENTS)     -->
<!-- ========================================== -->
<x-features.users.create-user-modal :roles="$roles" />
<x-features.users.view-user-modal />
<x-features.users.update-user-modal :roles="$roles" />
<x-features.users.delete-user-modal />

