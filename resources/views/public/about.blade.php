@extends('layouts.guest')

@section('title', 'About Us — Barangay Bagong Nayon 1 HOA')

@section('content')
<!-- Page Header Banner Matching Mockup -->
<div class="public-page-hero">
    <div class="container">
        <div class="hero-label-tag">ABOUT US</div>
        <h1 class="public-page-hero-title">Four decades of building a community in Bagong Nayon 1</h1>
        <p class="public-page-hero-subtitle">
            From a resettlement neighborhood in the early 1980s to a community of nearly 1,500 households, Bagong Nayon 1 has grown through the volunteer work of its homeowners.
        </p>
    </div>
</div>

<!-- 1. HOA History & Milestones -->
<x-public.about.history />

<!-- 2. Mission, Vision & Core Values -->
<x-public.about.mission-vision />

<!-- 3. HOA Officers & Committees -->
<x-public.about.officers />

<!-- 4. Organization Scope & Community Profile -->
<x-public.about.organization />
@endsection
