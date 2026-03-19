@extends('layouts.app')
@section('title', 'Booking Error')
@section('content')
<div class="text-center py-5">
    <i class="bi bi-exclamation-triangle display-2 text-warning opacity-60"></i>
    <h2 class="mt-3">Booking Failed</h2>
    <p class="text-muted">{{ $exception->getMessage() ?? 'An error occurred with your booking.' }}</p>
    <a href="{{ url()->previous() }}" class="btn btn-primary">Try Again</a>
</div>
@endsection
