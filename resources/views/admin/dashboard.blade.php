@extends('layouts.admin')

@section('title', 'Admin Console — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-2xl font-bold text-slate-900 m-0 mb-1">HOA Administration & Operations Console</h1>
    <p class="text-sm text-slate-500 m-0">Real-time oversight of community facility bookings, gate passes, incident reports, and document management</p>
</div>

<!-- Operations Metrics Grid Component -->
<x-admin.metrics />

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <x-ui.card title="Pending Action Items">
        <p class="text-sm text-slate-500 text-center py-6 m-0">All pending resident applications and facility reservations are currently processed.</p>
    </x-ui.card>

    <x-ui.card title="Recent System Audit Logs">
        <p class="text-sm text-slate-500 text-center py-6 m-0">No recent audit log actions recorded.</p>
    </x-ui.card>
</div>
@endsection
