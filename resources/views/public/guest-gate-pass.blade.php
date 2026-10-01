@extends('layouts.guest')

@section('title', 'A Digital Pass for Every Visitor Entering Bagong Nayon 1 — Barangay Bagong Nayon 1 HOA')

@section('content')
<!-- Page Header Banner -->
<x-ui.page-hero
    tag="GUEST GATE PASS"
    title="A digital pass for every visitor<br>entering Bagong Nayon 1"
    subtitle="The Guest Gate Pass replaces handwritten logbooks with a verified, QR-coded pass issued by the host resident — faster entry for guests and a complete record for security."
/>

<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
    <!-- 1. What It Is & Sample Digital Pass -->
    <x-public.gate-pass.pass-sample />
</div>

<!-- 2. Five Steps from Request to Entry (Full-Width Primary Section) -->
<x-public.gate-pass.process-steps />

<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
    <!-- 3. Visitor Requirements & Rules -->
    <x-public.gate-pass.rules-guidelines />

    <!-- 4. Sign-in CTA Banner -->
    <x-public.gate-pass.cta-banner />
</div>
@endsection
