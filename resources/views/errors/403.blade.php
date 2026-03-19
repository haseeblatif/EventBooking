@extends('layouts.app')
@section('title', '403 – Forbidden')
@section('content')
<div class="text-center py-5">
    <i class="bi bi-shield-lock display-2 text-danger opacity-50"></i>
    <h2 class="mt-3">Access Denied</h2>
    <p class="text-muted">You don't have permission to perform this action.</p>
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary me-2">Go Back</a>
    <a href="{{ route('events.index') }}" class="btn btn-primary">Home</a>
</div>
@endsection
