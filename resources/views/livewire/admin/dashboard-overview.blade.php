<div>
    @if ($actor->role === 'admin')
        <x-features.dashboard.admin-dashboard-view :actor="$actor" :capabilities="$capabilities" :metrics="$metrics" :pendingApplications="$pendingApplications" :recentResidents="$recentResidents" :advisories="$advisories" :draftCount="$draftCount" :activity="$activity" />
    @else
        <x-features.dashboard.staff-dashboard-view :actor="$actor" :capabilities="$capabilities" :metrics="$metrics" :pendingApplications="$pendingApplications" :recentResidents="$recentResidents" :advisories="$advisories" :draftCount="$draftCount" :activity="$activity" />
    @endif
</div>
