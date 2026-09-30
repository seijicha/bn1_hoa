@extends('layouts.app')

@section('title', 'Resident Dashboard — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="bg-primary text-white rounded-2xl p-6 sm:p-8 mb-6 relative overflow-hidden shadow-md">
    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white m-0 mb-2">Welcome Home, Resident</h1>
    <p class="text-emerald-100 text-sm sm:text-base max-w-xl m-0 leading-relaxed">
        Manage your household amenity reservations, request visitor passes, view pet/vehicle records, and stay connected with your community.
    </p>

    <!-- Resident Quick Actions Component -->
    <x-resident.quick-actions />
</div>

<!-- Metrics & Status Grid Component -->
<x-resident.metrics />

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Requests / Activity -->
    <x-ui.card title="Recent Household Requests">
        <p class="text-sm text-slate-500 text-center py-6 m-0">No recent requests submitted yet. Use the quick action buttons above to get started.</p>
    </x-ui.card>

    <!-- Community Advisories -->
    <x-ui.card title="Community Announcements">
        <x-slot:headerAction>
            <x-ui.button :href="route('public.advisories')" variant="outline-secondary" size="sm" icon="arrow-right" iconPosition="right">
                View All
            </x-ui.button>
        </x-slot:headerAction>

        <div class="flex flex-col divide-y divide-slate-100">
            <div class="flex items-start gap-4 py-3.5 first:pt-0 last:pb-0">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 bg-primary-light text-primary">
                    <x-ui.icon name="megaphone" :size="18" />
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-slate-800">Annual General Homeowners Meeting</div>
                    <div class="text-xs text-slate-400 mt-0.5">Posted 2 days ago</div>
                </div>
            </div>
            <div class="flex items-start gap-4 py-3.5 first:pt-0 last:pb-0">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 bg-red-50 text-red-600">
                    <x-ui.icon name="alert-triangle" :size="18" />
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-slate-800">Scheduled Water Tank Cleaning</div>
                    <div class="text-xs text-slate-400 mt-0.5">Posted 5 days ago</div>
                </div>
            </div>
        </div>
    </x-ui.card>
</div>
@endsection
