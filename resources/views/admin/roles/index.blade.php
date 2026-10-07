@extends('layouts.admin')

@section('title', 'Roles & Permissions Matrix — Admin Console')
@section('page_title', 'Roles & Permissions')

@section('content')
    <x-features.roles.role-management
        :roles="$roles"
        :activeRole="$activeRole"
        :permissions="$permissions"
        :allPermissions="$allPermissions"
        :metrics="$metrics"
    />
@endsection
