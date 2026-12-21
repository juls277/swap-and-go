<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\NewsPost;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['sometimes', 'required', 'date_format:Y-m', 'regex:/\A(?:19|20)\d{2}-(?:0[1-9]|1[0-2])\z/'],
        ]);

        $timezone = config('calendar.timezone');
        $today = CarbonImmutable::now($timezone);
        $month = CarbonImmutable::createFromFormat('!Y-m', $validated['month'] ?? $today->format('Y-m'), $timezone);
        $gridStart = $month->startOfWeek(CarbonImmutable::MONDAY);
        $gridEnd = $month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY)->startOfDay();

        // Include multi-day events and the adjacent days visible in the grid.
        $events = Event::query()->published()
            ->where('starts_at', '<', $gridEnd->addDay()->utc())
            ->where('ends_at', '>', $gridStart->utc())
            ->orderBy('starts_at')->orderBy('id')->get();

        $days = [];

        for ($date = $gridStart; $date->lte($gridEnd); $date = $date->addDay()) {
            $dayStart = $date->utc();
            $dayEnd = $date->addDay()->utc();

            $days[] = [
                'date' => $date,
                'events' => $events->filter(fn (Event $event) => $event->starts_at->lt($dayEnd) && $event->ends_at->gt($dayStart)),
            ];
        }

        $now = now();

        return view('calendar.index', [
            'month' => $month,
            'today' => $today,
            'timezone' => $timezone,
            'weeks' => array_chunk($days, 7),
            'upcomingEvents' => Event::query()->published()->where('starts_at', '>', $now)
                ->orderBy('starts_at')->paginate(5, ['*'], 'upcoming_page')->withQueryString(),
            'ongoingEvents' => Event::query()->published()->where('starts_at', '<=', $now)
                ->where('ends_at', '>', $now)->orderBy('starts_at')
                ->paginate(5, ['*'], 'ongoing_page')->withQueryString(),
            'pastEvents' => Event::query()->published()->where('ends_at', '<=', $now)
                ->orderByDesc('ends_at')->paginate(5, ['*'], 'past_page')->withQueryString(),
            'newsPosts' => NewsPost::query()->published()->orderByDesc('published_at')->orderByDesc('id')
                ->paginate(5, ['*'], 'news_page')->withQueryString(),
        ]);
    }
}
