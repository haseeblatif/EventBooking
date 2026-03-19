<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $cities = [
            'Lahore', 'Karachi', 'Islamabad', 'Rawalpindi',
            'Faisalabad', 'Multan', 'Peshawar', 'Quetta',
        ];

        $venues = [
            'Convention Centre', 'Expo Centre', 'Tech Park',
            'Grand Hall', 'Community Centre', 'University Auditorium',
            'Business Hub', 'Innovation Lab',
        ];

        $titles = [
            'Laravel Pakistan Meetup',
            'Tech Conference & Expo',
            'Startup Pitch Night',
            'AI & Machine Learning Summit',
            'Web Development Bootcamp',
            'Digital Marketing Workshop',
            'UX Design Masterclass',
            'Blockchain & Web3 Expo',
            'Cloud Computing Summit',
            'Cybersecurity Forum',
            'Open Source Dev Day',
            'Freelancing Success Workshop',
            'PHP Conference Pakistan',
            'Vue.js & React Symposium',
            'Mobile App Development Day',
        ];

        $totalSeats = fake()->numberBetween(50, 500);
        $city       = fake()->randomElement($cities);
        $venue      = fake()->randomElement($venues);

        return [
            'title'           => fake()->randomElement($titles),
            'description'     => fake()->paragraphs(3, true),
            'location'        => "{$venue}, {$city}",
            'event_date'      => fake()->dateTimeBetween('+3 days', '+6 months'),
            'total_seats'     => $totalSeats,
            'available_seats' => $totalSeats, // starts fully available; bookings decrement it
            'created_by'      => User::factory(),
        ];
    }
}
