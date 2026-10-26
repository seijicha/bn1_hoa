@props(['actor', 'capabilities', 'metrics', 'pendingApplications', 'recentResidents', 'advisories', 'draftCount', 'activity'])
<x-features.dashboard.dashboard-workspace :actor="$actor" :capabilities="$capabilities" :metrics="$metrics" :pendingApplications="$pendingApplications" :recentResidents="$recentResidents" :advisories="$advisories" :draftCount="$draftCount" :activity="$activity" />
