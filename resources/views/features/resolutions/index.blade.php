@extends('layouts.admin')

@section('title', 'Board Resolutions & Minutes — Governance Console')
@section('page_title', 'Board Resolutions')

@section('content')
    <x-features.resolutions.resolution-view
        :resolutions="$resolutions"
        :metrics="$metrics"
        :categories="$categories"
        :years="$years"
    />
@endsection
