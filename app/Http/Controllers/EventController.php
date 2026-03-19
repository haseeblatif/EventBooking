<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('creator')->latest('event_date');

        if ($request->filled('location')) {
            $query->location($request->location);
        }

        if ($request->filled('date')) {
            $query->date($request->date);
        }

        $events = $query->paginate(10)->withQueryString();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(StoreEventRequest $request)
    {
        $data                    = $request->validated();
        $data['created_by']      = auth()->id();
        $data['available_seats'] = $data['total_seats'];

        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load('creator', 'bookings.user');
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);
        return view('events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $data = $request->validated();

        // Recalculate available_seats if total_seats changed
        if (isset($data['total_seats']) && $data['total_seats'] != $event->total_seats) {
            $bookedSeats             = $event->total_seats - $event->available_seats;
            $data['available_seats'] = max(0, $data['total_seats'] - $bookedSeats);
        }

        $event->update($data);

        return redirect()->route('events.show', $event)->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
}
