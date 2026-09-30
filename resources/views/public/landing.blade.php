@extends('layouts.guest')

@section('title', 'Welcome — Barangay Bagong Nayon 1 HOA Portal')

@section('content')
<!-- 1. Centered Hero Section with Video Background Support -->
<x-public.home.hero />

<!-- 2. Who We Are (Image 2) -->
<x-public.home.overview />

<!-- 3. Our Services (Image Reference) -->
<x-public.home.services />

<!-- 4. Homeowner Testimonial & Contact CTA (Image Reference) -->
<x-public.home.testimonial />

<!-- 5. Latest Advisories (Image 4) -->
<x-public.home.featured-advisory />
@endsection

