<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Event;
use App\Notifications\BookingConfirmed;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
        use AuthorizesRequests;

    /**
     * List the authenticated user's bookings (paginated).
     */
    public function index()
    {
        $bookings = auth()->user()
            ->bookings()
            ->with('event')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Store a new booking with race-condition protection.
     */
    public function store(StoreBookingRequest $request, Event $event)
    {
        $seatsRequested = (int) $request->validated()['seats_booked'];

        $booking = DB::transaction(function () use ($event, $seatsRequested) {
            // Lock the event row to prevent concurrent over-bookings
            $lockedEvent = Event::lockForUpdate()->findOrFail($event->id);

            abort_if(
                $lockedEvent->available_seats < $seatsRequested,
                422,
                'Not enough seats available. Please refresh and try again.'
            );

            $booking = Booking::create([
                'user_id'      => auth()->id(),
                'event_id'     => $lockedEvent->id,
                'seats_booked' => $seatsRequested,
                'status'       => 'booked',
                'booking_date' => now(),
            ]);

            $lockedEvent->decrement('available_seats', $seatsRequested);

            return $booking;
        });

        // Send confirmation email (bonus feature)
        try {
            auth()->user()->notify(new BookingConfirmed($booking->load('event')));
        } catch (\Exception $e) {
            // Swallow mail failures so booking still succeeds
            logger()->warning('Booking notification failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('bookings.index')
            ->with('success', "Booking confirmed! {$seatsRequested} seat(s) reserved for \"{$event->title}\".");
    }

    /**
     * Show a single booking (owner only, enforced by policy).
     */
    public function show(Booking $booking)
    {
Gate::authorize('view', $booking);
        $booking->load('event');

        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancel a booking and restore available seats.
     */
    public function cancel(Booking $booking)
    {
        $this->authorize('cancel', $booking);

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'This booking is already cancelled.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            $booking->event->increment('available_seats', $booking->seats_booked);
        });

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking cancelled. Your seats have been released back to the event.');
    }
}
