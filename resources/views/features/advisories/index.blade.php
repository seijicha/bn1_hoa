@extends('layouts.admin')

@section('title', 'Community Advisories & Notices — Governance Console')
@section('page_title', 'Public Advisories')

@section('content')
    <x-features.advisories.advisory-view
        :advisories="$advisories"
        :metrics="$metrics"
        :categories="$categories"
    />
@endsection
