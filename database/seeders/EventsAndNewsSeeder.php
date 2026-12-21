<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\NewsPost;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class EventsAndNewsSeeder extends Seeder
{
    public function run(): void
    {
        $today = CarbonImmutable::now(config('calendar.timezone'))->startOfDay();
        $upcoming = $today->addDays(7)->setTime(10, 0)->utc();
        $past = $today->subDays(7)->setTime(10, 0)->utc();

        Event::query()->firstOrCreate(['title' => 'Demo: Campus swap day'], [
            'description' => 'Bring reusable items and help fellow students give them a new home. Volunteers can help set up, welcome visitors, and sort donations.',
            'location' => 'Student centre',
            'starts_at' => $upcoming,
            'ends_at' => $upcoming->addHours(3),
            'published_at' => now()->subDay(),
            'applications_close_at' => $upcoming->subDay(),
        ]);

        Event::query()->firstOrCreate(['title' => 'Demo: Community reuse workshop'], [
            'description' => 'A past workshop about repairing and reusing everyday items.',
            'location' => 'Student centre',
            'starts_at' => $past,
            'ends_at' => $past->addHours(2),
            'published_at' => $past->subDays(7),
            'applications_close_at' => $past->subDay(),
        ]);

        NewsPost::query()->firstOrCreate(['title' => 'Demo: Welcome to the community calendar'], [
            'body' => 'Explore upcoming and past events here. Open an upcoming event to apply to help organise it.',
            'published_at' => now()->subHour(),
        ]);
    }
}
