@extends('layouts.admin')

@section('title', 'System Audit Trail — Admin Console')
@section('page_title', 'System Audit Trail')

@section('content')
    <x-features.audit.audit-view
        :logs="$logs"
        :metrics="$metrics"
        :modules="$modules"
        :actions="$actions"
    />
@endsection
