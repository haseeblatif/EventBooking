@extends('layouts.app')
@section('title', '404 – Not Found')
@section('content')
<div class="text-center py-5">
    <i class="bi bi-search display-2 text-muted opacity-50"></i>
    <h2 class="mt-3">Page Not Found</h2>
    <p class="text-muted">The page you're looking for doesn't exist.</p>
    <a href="{{ route('events.index') }}" class="btn btn-primary">Back to Events</a>
</div>
@endsection
