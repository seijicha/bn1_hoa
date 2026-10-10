@extends('layouts.admin')

@section('title', 'Homeowners & Tenants Directory — Admin Console')
@section('page_title', 'Homeowners & Tenants Directory')

@section('content')
    <x-features.residents.resident-view :residents="$residents" :metrics="$metrics" />
@endsection
