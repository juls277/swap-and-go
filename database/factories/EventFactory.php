<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = now()->addDays(7);

        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'location' => 'Student centre',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'published_at' => now()->subDay(),
            'applications_close_at' => $startsAt->copy()->subDay(),
        ];
    }
}
