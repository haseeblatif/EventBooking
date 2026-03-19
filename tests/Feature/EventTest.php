<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    private function makeEvent(array $attrs = []): Event
    {
        return Event::factory()->create($attrs);
    }

    public function test_guests_can_view_events_list(): void
    {
        $this->makeEvent();
        $this->get(route('events.index'))->assertOk();
    }

    public function test_guests_can_view_single_event(): void
    {
        $event = $this->makeEvent();
        $this->get(route('events.show', $event))->assertOk()->assertSee($event->title);
    }

    public function test_authenticated_user_can_create_event(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('events.store'), [
            'title'       => 'Test Event',
            'description' => 'A great test event.',
            'location'    => 'Lahore, Pakistan',
            'event_date'  => now()->addMonth()->format('Y-m-d H:i:s'),
            'total_seats' => 100,
        ])->assertRedirect(route('events.index'));

        $this->assertDatabaseHas('events', [
            'title'           => 'Test Event',
            'total_seats'     => 100,
            'available_seats' => 100,
            'created_by'      => $user->id,
        ]);
    }

    public function test_guest_cannot_create_event(): void
    {
        $this->post(route('events.store'), [])->assertRedirect(route('login'));
    }

    public function test_owner_can_edit_event(): void
    {
        $user  = User::factory()->create();
        $event = $this->makeEvent(['created_by' => $user->id]);

        $this->actingAs($user)->put(route('events.update', $event), [
            'title'       => 'Updated Title',
            'description' => $event->description,
            'location'    => $event->location,
            'event_date'  => now()->addMonth()->format('Y-m-d H:i:s'),
            'total_seats' => $event->total_seats,
        ])->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Updated Title']);
    }

    public function test_non_owner_cannot_edit_event(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();
        $event    = $this->makeEvent(['created_by' => $owner->id]);

        $this->actingAs($attacker)->put(route('events.update', $event), [
            'title'       => 'Hacked Title',
            'location'    => 'Hack City',
            'event_date'  => now()->addMonth()->format('Y-m-d H:i:s'),
            'total_seats' => 10,
        ])->assertForbidden();
    }

    public function test_owner_can_delete_event(): void
    {
        $user  = User::factory()->create();
        $event = $this->makeEvent(['created_by' => $user->id]);

        $this->actingAs($user)->delete(route('events.destroy', $event))
            ->assertRedirect(route('events.index'));

        $this->assertModelMissing($event);
    }

    public function test_events_can_be_filtered_by_location(): void
    {
        $this->makeEvent(['location' => 'Lahore Expo Centre']);
        $this->makeEvent(['location' => 'Karachi Convention Hall']);

        $response = $this->get(route('events.index', ['location' => 'Lahore']));
        $response->assertOk()->assertSee('Lahore')->assertDontSee('Karachi');
    }
}
