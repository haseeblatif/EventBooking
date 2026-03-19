@extends('layouts.app')
@section('title', $event->title)

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
        <li class="breadcrumb-item active">{{ Str::limit($event->title, 50) }}</li>
    </ol>
</nav>

<div class="row g-4">
    {{-- Main info --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h1 class="h2 fw-bold mb-3">{{ $event->title }}</h1>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                            <div>
                                <div class="small fw-medium text-dark">Location</div>
                                <div class="small">{{ $event->location }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-calendar-event-fill text-primary fs-5"></i>
                            <div>
                                <div class="small fw-medium text-dark">Date & Time</div>
                                <div class="small">{{ $event->event_date->format('D, M j, Y – g:i A') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-person-fill text-primary fs-5"></i>
                            <div>
                                <div class="small fw-medium text-dark">Organizer</div>
                                <div class="small">{{ $event->creator->name }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="bi bi-people-fill text-primary fs-5"></i>
                            <div>
                                <div class="small fw-medium text-dark">Total Capacity</div>
                                <div class="small">{{ $event->total_seats }} seats</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($event->description)
                <hr>
                <h5 class="fw-semibold mb-3">About this Event</h5>
                <div class="text-muted" style="white-space: pre-wrap; line-height: 1.7;">{{ $event->description }}</div>
                @endif
            </div>
        </div>

        {{-- Owner controls --}}
        @auth
        @if($event->created_by === auth()->id())
        <div class="card border-warning mb-4">
            <div class="card-body d-flex gap-2 align-items-center">
                <i class="bi bi-pencil-square text-warning fs-5 me-1"></i>
                <span class="text-muted small me-3">You created this event.</span>
                <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('events.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Permanently delete this event and all its bookings?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
        @endif
        @endauth
    </div>

    {{-- Booking sidebar --}}
    <div class="col-lg-4">
        <div class="card sticky-top" style="top: 1rem; z-index: 10;">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0"><i class="bi bi-ticket-perforated me-2"></i>Book Your Seats</h5>
            </div>
            <div class="card-body p-4">
                {{-- Availability --}}
                @php
                    $booked = $event->total_seats - $event->available_seats;
                    $pct    = $event->total_seats > 0 ? ($booked / $event->total_seats) * 100 : 0;
                @endphp
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Availability</span>
                        <strong class="{{ $event->available_seats == 0 ? 'text-danger' : 'text-success' }}">
                            {{ $event->available_seats }} / {{ $event->total_seats }} seats free
                        </strong>
                    </div>
                    <div class="progress mb-1" style="height: 8px;">
                        <div class="progress-bar bg-{{ $pct >= 90 ? 'danger' : ($pct >= 60 ? 'warning' : 'success') }}"
                             style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="small text-muted">{{ $booked }} of {{ $event->total_seats }} seats booked</div>
                </div>

                @auth
                    @if($event->event_date->isPast())
                        <div class="alert alert-secondary py-2 text-center mb-0">
                            <i class="bi bi-clock-history me-1"></i> This event has already passed.
                        </div>
                    @elseif($event->available_seats === 0)
                        <div class="alert alert-danger py-2 text-center mb-0">
                            <i class="bi bi-x-circle me-1"></i> Sold Out! No seats remaining.
                        </div>
                    @elseif($event->created_by === auth()->id())
                        <div class="alert alert-info py-2 text-center mb-0">
                            <i class="bi bi-info-circle me-1"></i> You cannot book your own event.
                        </div>
                    @else
                        <form action="{{ route('bookings.store', $event) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-medium">Number of Seats</label>
                                <input type="number" name="seats_booked"
                                       class="form-control form-control-lg @error('seats_booked') is-invalid @enderror"
                                       min="1" max="{{ $event->available_seats }}"
                                       value="{{ old('seats_booked', 1) }}" required>
                                @error('seats_booked')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Max {{ $event->available_seats }} seat(s) available
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-ticket-perforated me-1"></i> Confirm Booking
                            </button>
                        </form>
                    @endif
                @else
                    <div class="text-center">
                        <p class="text-muted small mb-3">
                            You need to be logged in to book seats.
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login to Book
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100 mt-2">
                            Create Free Account
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
