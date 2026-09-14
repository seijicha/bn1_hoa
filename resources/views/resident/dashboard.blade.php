@extends('layouts.app')

@section('title', 'Resident Dashboard — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="dashboard-hero">
    <h1 class="dashboard-hero-title">Welcome Home, Resident</h1>
    <p class="dashboard-hero-subtitle">
        Manage your household amenity reservations, request visitor passes, view pet/vehicle records, and stay connected with your community.
    </p>

    <!-- Resident Quick Actions Component -->
    <x-resident.quick-actions />
</div>

<!-- Metrics & Status Grid Component -->
<x-resident.metrics />

<div class="d-grid grid-2 gap-6">
    <!-- Recent Requests / Activity -->
    <x-ui.card title="Recent Household Requests">
        <p class="text-sm text-muted text-center py-6">No recent requests submitted yet. Use the quick action buttons above to get started.</p>
    </x-ui.card>

    <!-- Community Advisories -->
    <x-ui.card title="Community Announcements">
        <x-slot:headerAction>
            <x-ui.button :href="route('public.advisories')" variant="outline-secondary" size="sm" icon="arrow-right" iconPosition="right">
                View All
            </x-ui.button>
        </x-slot:headerAction>

        <div class="recent-activity-list">
            <div class="activity-item">
                <div class="activity-icon" style="background-color: var(--color-primary-light); color: var(--color-primary);">
                    <x-ui.icon name="megaphone" :size="18" />
                </div>
                <div class="activity-content">
                    <div class="activity-title">Annual General Homeowners Meeting</div>
                    <div class="activity-time">Posted 2 days ago</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon" style="background-color: #fef2f2; color: #ef4444;">
                    <x-ui.icon name="alert-triangle" :size="18" />
                </div>
                <div class="activity-content">
                    <div class="activity-title">Scheduled Water Tank Cleaning</div>
                    <div class="activity-time">Posted 5 days ago</div>
                </div>
            </div>
        </div>
    </x-ui.card>
</div>
@endsection
