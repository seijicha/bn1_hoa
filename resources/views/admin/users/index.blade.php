@extends('layouts.admin')

@section('title', 'User Management — Admin Console')
@section('page_title', 'User Management')

@section('content')
    <x-features.users.user-management :users="$users" :metrics="$metrics" :roles="$roles ?? null" />
@endsection
