<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Fixed test users ─────────────────────────────────────────
        $admin = User::factory()->create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $testUser = User::factory()->create([
            'name'     => 'Test User',
            'email'    => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        // ── Extra random users ────────────────────────────────────────
        $randomUsers = User::factory(8)->create();

        // ── Events ───────────────────────────────────────────────────
        // Admin creates 8 events
        $adminEvents = Event::factory(8)->create(['created_by' => $admin->id]);

        // Test user creates 4 events
        $testEvents  = Event::factory(4)->create(['created_by' => $testUser->id]);

        // Random users each create 1 event
        $allEvents = $adminEvents->merge($testEvents);
        foreach ($randomUsers->take(5) as $u) {
            $allEvents->push(Event::factory()->create(['created_by' => $u->id]));
        }

        // ── Sample bookings for testUser ──────────────────────────────
        // Book 3 of the admin's events
        foreach ($adminEvents->take(3) as $event) {
            $seats = min(2, $event->available_seats);
            if ($seats > 0) {
                Booking::create([
                    'user_id'      => $testUser->id,
                    'event_id'     => $event->id,
                    'seats_booked' => $seats,
                    'status'       => 'booked',
                    'booking_date' => now(),
                ]);
                $event->decrement('available_seats', $seats);
            }
        }

        // One cancelled booking for testUser
        $cancelEvent = $adminEvents->get(3);
        if ($cancelEvent && $cancelEvent->available_seats >= 1) {
            Booking::create([
                'user_id'      => $testUser->id,
                'event_id'     => $cancelEvent->id,
                'seats_booked' => 1,
                'status'       => 'cancelled',
                'booking_date' => now()->subDays(2),
            ]);
        }

        $this->command->info('✅ Seeder complete!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@example.com', 'password123'],
                ['User',  'test@example.com',  'password123'],
            ]
        );
    }
}
