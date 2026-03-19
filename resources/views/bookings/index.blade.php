@extends('layouts.app')
@section('title', 'My Bookings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">My Bookings</h2>
        <p class="text-muted mb-0 small">{{ $bookings->total() }} total booking(s)</p>
    </div>
    <a href="{{ route('events.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-calendar3 me-1"></i> Browse Events
    </a>
</div>

@if($bookings->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-ticket-perforated display-3 text-muted opacity-40"></i>
        <h4 class="mt-3 text-muted">No bookings yet</h4>
        <p class="text-muted mb-4">You haven't booked any events. Find something you'd like to attend!</p>
        <a href="{{ route('events.index') }}" class="btn btn-primary">
            <i class="bi bi-calendar3 me-1"></i> Browse Events
        </a>
    </div>
</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Event</th>
                    <th>Event Date</th>
                    <th>Location</th>
                    <th class="text-center">Seats</th>
                    <th>Booked On</th>
                    <th class="text-center">Status</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td class="ps-4 text-muted small">{{ $booking->id }}</td>
                <td>
                    <a href="{{ route('events.show', $booking->event) }}" class="fw-medium text-decoration-none">
                        {{ $booking->event->title }}
                    </a>
                </td>
                <td class="small text-muted">
                    {{ $booking->event->event_date->format('M j, Y') }}<br>
                    <span class="text-muted">{{ $booking->event->event_date->format('g:i A') }}</span>
                </td>
                <td class="small text-muted">{{ Str::limit($booking->event->location, 30) }}</td>
                <td class="text-center">
                    <span class="badge bg-primary rounded-pill">{{ $booking->seats_booked }}</span>
                </td>
                <td class="small text-muted">{{ $booking->booking_date->format('M j, Y g:i A') }}</td>
                <td class="text-center">
                    <span class="badge rounded-pill {{ $booking->status === 'booked' ? 'bg-success' : 'bg-danger' }}">
                        <i class="bi bi-{{ $booking->status === 'booked' ? 'check' : 'x' }}-circle me-1"></i>
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
                <td class="text-end pe-4">
                    @if($booking->status === 'booked' && $booking->event->event_date->isFuture())
                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                          onsubmit="return confirm('Cancel this booking? Your seats will be released.')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </button>
                    </form>
                    @else
                    <span class="text-muted small">–</span>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $bookings->links() }}
</div>
@endif
@endsection
