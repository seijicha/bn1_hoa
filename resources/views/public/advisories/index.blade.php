@extends('layouts.guest')

@section('title', 'Official Community Announcements and Notices — Barangay Bagong Nayon 1 HOA')

@section('content')
<x-public.advisories.advisory-view :advisories="$advisories ?? collect()" />
@endsection
