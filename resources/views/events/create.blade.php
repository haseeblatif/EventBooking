@extends('layouts.app')
@section('title', 'Create Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="fw-bold mb-0">Create New Event</h2>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('events.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            Event Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="e.g. Laravel Pakistan Meetup 2025" autofocus required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Tell attendees what this event is about...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            Location <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location') }}"
                               placeholder="e.g. Expo Centre, Lahore" required>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">
                                Event Date & Time <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" name="event_date"
                                   class="form-control @error('event_date') is-invalid @enderror"
                                   value="{{ old('event_date') }}"
                                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" required>
                            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">
                                Total Seats <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="total_seats"
                                   class="form-control @error('total_seats') is-invalid @enderror"
                                   value="{{ old('total_seats') }}"
                                   min="1" max="100000" placeholder="e.g. 200" required>
                            @error('total_seats')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-calendar-plus me-1"></i> Create Event
                        </button>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
