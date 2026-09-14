@extends('layouts.guest')

@section('title', 'Amenity Rental Guidelines & Rates — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="container py-8">
    <div class="section-header">
        <h1 class="section-title">Amenity Rental Guidelines & Fee Schedule</h1>
        <p class="section-subtitle">Official booking rules, hourly rates, and security deposit terms for community facilities</p>
    </div>

    <!-- Facility Fee Schedule Table Component -->
    <x-public.rate-table />

    <!-- Booking Process & Regulations Component -->
    <x-public.guideline-rules />
</div>
@endsection
