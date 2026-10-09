@extends('layouts.admin')

@section('title', 'User Management — Admin Console')
@section('page_title', 'User Management')

@section('content')
    <x-features.users.user-view :users="$users" :metrics="$metrics" :roles="$roles ?? null" />
@endsection
