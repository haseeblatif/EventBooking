@extends('layouts.app')
@section('title', 'Events')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Events</h2>
        <p class="text-muted mb-0 small">{{ $events->total() }} event(s) found</p>
    </div>
    @auth
    <a href="{{ route('events.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Create Event
    </a>
    @endauth
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('events.index') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-medium mb-1">Location</label>
                    <input type="text" name="location" class="form-control form-control-sm"
                           placeholder="Search by city or venue..." value="{{ request('location') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-medium mb-1">Date</label>
                    <input type="date" name="date" class="form-control form-control-sm"
                           value="{{ request('date') }}">
                </div>
                <div class="col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    @if(request('location') || request('date'))
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x"></i> Clear
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@if($events->isEmpty())
<div class="text-center py-5 my-4">
    <i class="bi bi-calendar-x display-3 text-muted opacity-50"></i>
    <h4 class="mt-3 text-muted">No events found</h4>
    <p class="text-muted">Try adjusting your filters or
        @auth <a href="{{ route('events.create') }}">create a new event</a>. @else check back soon. @endauth
    </p>
</div>
@else
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
    @foreach($events as $event)
    <div class="col">
        <div class="card h-100 event-card">
            <div class="card-body d-flex flex-column">
                {{-- Seat badge --}}
                <div class="d-flex justify-content-between align-items-start mb-2">
                    @if($event->available_seats === 0)
                        <span class="seat-badge bg-danger text-white">Sold Out</span>
                    @elseif($event->available_seats <= $event->total_seats * 0.1)
                        <span class="seat-badge bg-warning text-dark">
                            <i class="bi bi-fire"></i> {{ $event->available_seats }} left
                        </span>
                    @else
                        <span class="seat-badge bg-success bg-opacity-10 text-success">
                            {{ $event->available_seats }} seats available
                        </span>
                    @endif

                    @if($event->event_date->isPast())
                        <span class="badge bg-secondary">Past</span>
                    @endif
                </div>

                <h5 class="card-title fw-semibold mb-2">
                    <a href="{{ route('events.show', $event) }}"
                       class="text-decoration-none text-dark stretched-link">
                        {{ $event->title }}
                    </a>
                </h5>

                <p class="text-muted small mb-1">
                    <i class="bi bi-geo-alt text-primary me-1"></i>{{ $event->location }}
                </p>
                <p class="text-muted small mb-3">
                    <i class="bi bi-calendar3 text-primary me-1"></i>
                    {{ $event->event_date->format('D, M j, Y') }}
                    <span class="ms-1">{{ $event->event_date->format('g:i A') }}</span>
                </p>

                @if($event->description)
                <p class="text-muted small flex-grow-1 mb-3">
                    {{ Str::limit($event->description, 100) }}
                </p>
                @endif

                {{-- Seat progress bar --}}
                @php
                    $booked = $event->total_seats - $event->available_seats;
                    $pct    = $event->total_seats > 0 ? ($booked / $event->total_seats) * 100 : 0;
                @endphp
                <div class="mt-auto">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>{{ $booked }} booked</span>
                        <span>{{ $event->total_seats }} total</span>
                    </div>
                    <div class="progress" style="height:5px;">
                        <div class="progress-bar bg-{{ $pct >= 90 ? 'danger' : ($pct >= 60 ? 'warning' : 'primary') }}"
                             style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                <small class="text-muted">
                    <i class="bi bi-person me-1"></i>{{ $event->creator->name }}
                </small>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $events->links() }}
</div>
@endif
@endsection
