<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Ensure authenticated user owns the booking in the route.
 * Used as supplemental protection on booking routes (Policy handles
 * the primary check; this provides middleware-level enforcement).
 */
class EnsureBookingOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $booking = $request->route('booking');

        if ($booking instanceof Booking && $booking->user_id !== auth()->id()) {
            abort(403, 'You do not have access to this booking.');
        }

        return $next($request);
    }
}
