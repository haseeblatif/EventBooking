@extends('layouts.app')
@section('title', 'Edit Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="fw-bold mb-0">Edit Event</h2>
        </div>

        @if($event->total_seats !== $event->available_seats)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div class="small">
                <strong>Note:</strong> {{ $event->total_seats - $event->available_seats }} seat(s)
                are already booked. Reducing total seats below this number will be prevented.
                Available seats will be recalculated automatically.
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('events.update', $event) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            Event Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $event->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $event->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            Location <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location', $event->location) }}" required>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">
                                Event Date & Time <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" name="event_date"
                                   class="form-control @error('event_date') is-invalid @enderror"
                                   value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}"
                                   required>
                            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">
                                Total Seats <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="total_seats"
                                   class="form-control @error('total_seats') is-invalid @enderror"
                                   value="{{ old('total_seats', $event->total_seats) }}"
                                   min="{{ $event->total_seats - $event->available_seats }}"
                                   required>
                            @error('total_seats')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Min: {{ $event->total_seats - $event->available_seats }} (already booked)</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-save me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
