@extends('layouts.app')
@section('title', 'Booking #' . $booking->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="fw-bold mb-0">Booking Details</h2>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white py-3">
                <span class="fw-semibold">Booking #{{ $booking->id }}</span>
                <span class="badge rounded-pill fs-6 {{ $booking->status === 'booked' ? 'bg-success' : 'bg-danger' }}">
                    <i class="bi bi-{{ $booking->status === 'booked' ? 'check' : 'x' }}-circle me-1"></i>
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted fw-normal">Event</dt>
                    <dd class="col-7 fw-semibold">
                        <a href="{{ route('events.show', $booking->event) }}" class="text-decoration-none">
                            {{ $booking->event->title }}
                        </a>
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Event Date</dt>
                    <dd class="col-7">{{ $booking->event->event_date->format('D, M j, Y – g:i A') }}</dd>

                    <dt class="col-5 text-muted fw-normal">Location</dt>
                    <dd class="col-7">{{ $booking->event->location }}</dd>

                    <dt class="col-5 text-muted fw-normal">Seats Booked</dt>
                    <dd class="col-7">
                        <span class="badge bg-primary rounded-pill">{{ $booking->seats_booked }}</span>
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Booking Date</dt>
                    <dd class="col-7">{{ $booking->booking_date->format('D, M j, Y g:i A') }}</dd>

                    <dt class="col-5 text-muted fw-normal">Booked By</dt>
                    <dd class="col-7">{{ $booking->user->name }}</dd>
                </dl>
            </div>

            @if($booking->status === 'booked' && $booking->event->event_date->isFuture())
            <div class="card-footer bg-transparent">
                <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                      onsubmit="return confirm('Cancel this booking? Your seats will be released back to the event.')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i> Cancel This Booking
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
