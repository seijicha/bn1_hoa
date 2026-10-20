@extends('layouts.admin')

@section('title', 'Account Verifications — Admin Console')
@section('page_title', 'Account Verifications')

@section('content')
    <x-features.verifications.verification-view :verifications="$verifications" :metrics="$metrics" :streets="$streets" />
@endsection
