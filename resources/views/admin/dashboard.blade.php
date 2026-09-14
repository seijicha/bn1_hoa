@extends('layouts.admin')

@section('title', 'Admin Console — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="section-header">
    <h1 class="section-title">HOA Administration & Operations Console</h1>
    <p class="section-subtitle">Real-time oversight of community facility bookings, gate passes, incident reports, and document management</p>
</div>

<!-- Operations Metrics Grid Component -->
<x-admin.metrics />

<div class="d-grid grid-2 gap-6">
    <x-ui.card title="Pending Action Items">
        <p class="text-sm text-muted text-center py-6">All pending resident applications and facility reservations are currently processed.</p>
    </x-ui.card>

    <x-ui.card title="Recent System Audit Logs">
        <p class="text-sm text-muted text-center py-6">No recent audit log actions recorded.</p>
    </x-ui.card>
</div>
@endsection
