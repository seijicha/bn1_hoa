@extends('layouts.guest')

@section('title', 'Welcome — Barangay Bagong Nayon 1 HOA Portal')

@section('content')
<x-public.home.home-view :featuredAdvisories="$featuredAdvisories ?? collect()" />
@endsection
