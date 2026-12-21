<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\NewsPost;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Seeders\EventsAndNewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2026-12-21 12:00:00', 'UTC'));
        config(['calendar.timezone' => 'Europe/Ljubljana']);
    }

    public function test_calendar_and_detail_pages_require_login(): void
    {
        $event = Event::factory()->create();
        $newsPost = NewsPost::factory()->create();

        foreach (['/calendar', "/events/{$event->id}", "/news/{$newsPost->id}"] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_calendar_shows_published_upcoming_ongoing_past_events_and_news(): void
    {
        $upcoming = Event::factory()->create(['title' => 'Future swap day', 'published_at' => now()]);
        $ongoing = Event::factory()->create([
            'title' => 'Workshop happening now',
            'starts_at' => now(),
            'ends_at' => now()->addHour(),
        ]);
        $past = Event::factory()->create([
            'title' => 'Previous reuse workshop',
            'starts_at' => now()->subHours(2),
            'ends_at' => now(),
        ]);
        Event::factory()->create(['title' => 'Hidden draft event', 'published_at' => null]);
        Event::factory()->create(['title' => 'Scheduled event announcement', 'published_at' => now()->addDay()]);
        NewsPost::factory()->create(['title' => 'Published community news', 'published_at' => now()]);
        NewsPost::factory()->create(['title' => 'Hidden draft news', 'published_at' => null]);
        NewsPost::factory()->create(['title' => 'Scheduled news article', 'published_at' => now()->addHour()]);

        $response = $this->actingAs(User::factory()->create())->get('/calendar');

        $response->assertOk()->assertSeeText('December 2026')
            ->assertSeeText('Future swap day')->assertSeeText('Workshop happening now')
            ->assertSeeText('Previous reuse workshop')->assertSeeText('Published community news')
            ->assertDontSeeText('Hidden draft event')->assertDontSeeText('Scheduled event announcement')
            ->assertDontSeeText('Hidden draft news')->assertDontSeeText('Scheduled news article');

        $this->assertSame([$upcoming->id], $response->viewData('upcomingEvents')->pluck('id')->all());
        $this->assertSame([$ongoing->id], $response->viewData('ongoingEvents')->pluck('id')->all());
        $this->assertSame([$past->id], $response->viewData('pastEvents')->pluck('id')->all());
    }

    public function test_empty_calendar_and_month_navigation_work(): void
    {
        $this->actingAs(User::factory()->create())->get('/calendar?month=2027-01')
            ->assertOk()->assertSeeText('January 2027')
            ->assertSee(route('calendar.index', ['month' => '2026-12']))
            ->assertSee(route('calendar.index', ['month' => '2027-02']))
            ->assertSeeText('No upcoming events have been published.')
            ->assertSeeText('No past events have been published.')
            ->assertSeeText('No news has been published yet.');

        $this->get('/dashboard')->assertOk()->assertSee(route('calendar.index'));
        $this->get('/calendar?month=1900-01')->assertOk();
        $this->get('/calendar?month=2099-12')->assertOk();
    }

    public function test_invalid_months_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['2026-13', 'not-a-month', '1899-12', '2100-01', '2026-01-15', ''] as $month) {
            $this->getJson('/calendar?month='.urlencode($month))
                ->assertUnprocessable()->assertJsonValidationErrors('month');
        }

        $this->getJson('/calendar?month[]=2026-12')->assertUnprocessable();
    }

    public function test_grid_uses_local_dates_and_includes_events_crossing_month_boundaries(): void
    {
        $crossMonth = Event::factory()->create([
            'starts_at' => '2026-12-31 22:30:00',
            'ends_at' => '2027-01-01 01:00:00',
        ]);
        $midnightEnd = Event::factory()->create([
            'starts_at' => '2026-12-30 23:00:00',
            'ends_at' => '2026-12-31 23:00:00',
        ]);
        $localNextDay = Event::factory()->create([
            'starts_at' => '2027-01-15 23:30:00',
            'ends_at' => '2027-01-16 00:30:00',
        ]);

        $response = $this->actingAs(User::factory()->create())->get('/calendar?month=2027-01');
        $response->assertOk();
        $days = collect($response->viewData('weeks'))->flatten(1)
            ->keyBy(fn (array $day) => $day['date']->toDateString());

        $this->assertTrue($days['2026-12-31']['events']->contains('id', $crossMonth->id));
        $this->assertTrue($days['2027-01-01']['events']->contains('id', $crossMonth->id));
        $this->assertTrue($days['2026-12-31']['events']->contains('id', $midnightEnd->id));
        $this->assertFalse($days['2027-01-01']['events']->contains('id', $midnightEnd->id));
        $this->assertFalse($days['2027-01-15']['events']->contains('id', $localNextDay->id));
        $this->assertTrue($days['2027-01-16']['events']->contains('id', $localNextDay->id));
    }

    public function test_grid_handles_daylight_saving_time(): void
    {
        $localStart = CarbonImmutable::parse('2027-03-28 00:00:00', 'Europe/Ljubljana');
        $event = Event::factory()->create([
            'starts_at' => $localStart->utc(),
            'ends_at' => $localStart->addDay()->utc(),
        ]);

        $response = $this->actingAs(User::factory()->create())->get('/calendar?month=2027-03');
        $response->assertOk();
        $days = collect($response->viewData('weeks'))->flatten(1)
            ->keyBy(fn (array $day) => $day['date']->toDateString());

        $this->assertEquals(23, $localStart->utc()->diffInHours($localStart->addDay()->utc()));
        $this->assertFalse($days['2027-03-27']['events']->contains('id', $event->id));
        $this->assertTrue($days['2027-03-28']['events']->contains('id', $event->id));
        $this->assertFalse($days['2027-03-29']['events']->contains('id', $event->id));
    }

    public function test_unpublished_events_and_news_cannot_be_opened_directly(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([null, now()->addDay()] as $publishedAt) {
            $event = Event::factory()->create(['published_at' => $publishedAt]);
            $newsPost = NewsPost::factory()->create(['published_at' => $publishedAt]);
            $this->get("/events/{$event->id}")->assertNotFound();
            $this->get("/news/{$newsPost->id}")->assertNotFound();
        }
    }

    public function test_event_and_news_content_is_escaped_including_page_titles(): void
    {
        $text = '<script>alert("unsafe")</script>';
        $event = Event::factory()->create(['title' => $text, 'description' => $text, 'location' => $text]);
        $newsPost = NewsPost::factory()->create(['title' => $text, 'body' => $text]);
        $this->actingAs(User::factory()->create());

        foreach (['/calendar', "/events/{$event->id}", "/news/{$newsPost->id}"] as $url) {
            $this->get($url)->assertOk()->assertSee(e($text), false)->assertDontSee('<script>', false);
        }
    }

    public function test_event_and_news_sections_are_paginated_independently(): void
    {
        Event::factory()->count(6)->create();
        Event::factory()->count(6)->create(['starts_at' => now()->subDays(2), 'ends_at' => now()->subDay()]);
        NewsPost::factory()->count(6)->create();

        $response = $this->actingAs(User::factory()->create())
            ->get('/calendar?month=2026-12&upcoming_page=2&past_page=2&news_page=2');

        $response->assertOk();
        foreach (['upcomingEvents', 'pastEvents', 'newsPosts'] as $section) {
            $this->assertSame(2, $response->viewData($section)->currentPage());
            $this->assertCount(1, $response->viewData($section)->items());
        }
    }

    public function test_demo_seeder_can_run_twice_without_duplicates_or_new_users(): void
    {
        $this->seed(EventsAndNewsSeeder::class);
        $this->seed(EventsAndNewsSeeder::class);

        $this->assertDatabaseCount('events', 2);
        $this->assertDatabaseCount('news_posts', 1);
        $this->assertDatabaseCount('users', 0);

        $this->actingAs(User::factory()->create())->get('/calendar')->assertOk()
            ->assertSeeText('Demo: Campus swap day')
            ->assertSeeText('Demo: Community reuse workshop');
    }
}
