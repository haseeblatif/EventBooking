<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function futureEvent(array $attrs = []): Event
    {
        return Event::factory()->create(array_merge([
            'event_date'      => now()->addMonth(),
            'total_seats'     => 100,
            'available_seats' => 100,
        ], $attrs));
    }

    public function test_authenticated_user_can_book_seats(): void
    {
        $user  = User::factory()->create();
        $event = $this->futureEvent();

        $this->actingAs($user)->post(route('bookings.store', $event), [
            'seats_booked' => 3,
        ])->assertRedirect(route('bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'user_id'      => $user->id,
            'event_id'     => $event->id,
            'seats_booked' => 3,
            'status'       => 'booked',
        ]);

        $this->assertDatabaseHas('events', [
            'id'              => $event->id,
            'available_seats' => 97,
        ]);
    }

    public function test_guest_cannot_book(): void
    {
        $event = $this->futureEvent();
        $this->post(route('bookings.store', $event), ['seats_booked' => 1])
            ->assertRedirect(route('login'));
    }

    public function test_cannot_book_more_than_available_seats(): void
    {
        $user  = User::factory()->create();
        $event = $this->futureEvent(['available_seats' => 5]);

        $this->actingAs($user)->post(route('bookings.store', $event), [
            'seats_booked' => 10,
        ])->assertSessionHasErrors('seats_booked');
    }

    public function test_user_can_cancel_booking(): void
    {
        $user    = User::factory()->create();
        $event   = $this->futureEvent(['available_seats' => 90]);
        $booking = Booking::factory()->create([
            'user_id'      => $user->id,
            'event_id'     => $event->id,
            'seats_booked' => 5,
            'status'       => 'booked',
        ]);

        $this->actingAs($user)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'available_seats' => 95]);
    }

    public function test_user_cannot_cancel_another_users_booking(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();
        $event    = $this->futureEvent();
        $booking  = Booking::factory()->create([
            'user_id'  => $owner->id,
            'event_id' => $event->id,
            'status'   => 'booked',
        ]);

        $this->actingAs($attacker)
            ->patch(route('bookings.cancel', $booking))
            ->assertForbidden();
    }

    public function test_user_can_view_own_bookings(): void
    {
        $user    = User::factory()->create();
        $event   = $this->futureEvent();
        Booking::factory()->create(['user_id' => $user->id, 'event_id' => $event->id]);

        $this->actingAs($user)->get(route('bookings.index'))->assertOk();
    }

    public function test_user_cannot_view_another_users_booking(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();
        $event    = $this->futureEvent();
        $booking  = Booking::factory()->create(['user_id' => $owner->id, 'event_id' => $event->id]);

        $this->actingAs($attacker)
            ->get(route('bookings.show', $booking))
            ->assertForbidden();
    }
}
