@extends(auth()->user()?->role === \App\Models\User::ROLE_RESIDENT ? 'layouts.app' : 'layouts.admin')

@section('title', 'Dashboard — Bagong Nayon 1 HOA')

@section('content')
<div class="space-y-8 py-2" data-dashboard>
    @if(auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
        <!-- Administrator Feature Dashboard -->
        <x-features.dashboard.admin-dashboard-view />
    @elseif(auth()->user()?->role === \App\Models\User::ROLE_STAFF)
        <!-- Staff Operations Feature Dashboard -->
        <x-features.dashboard.staff-dashboard-view />
    @else
        <!-- Resident Portal Feature Dashboard -->
        <x-features.dashboard.resident-dashboard-view />
    @endif
</div>
@endsection
