@extends('layouts.community', ['pageTitle' => 'Calendar and news'])

@section('content')
    <h1>Calendar and news</h1>
    <p>Browse events or open a future event to apply to help organise it.</p>
    <p>All event times are shown in {{ $timezone }}.</p>

    <nav aria-label="Calendar months">
        @if ($month->format('Y-m') > '1900-01')
            <a href="{{ route('calendar.index', ['month' => $month->subMonth()->format('Y-m')]) }}">Previous month</a>
        @endif
        <a href="{{ route('calendar.index') }}">This month</a>
        @if ($month->format('Y-m') < '2099-12')
            <a href="{{ route('calendar.index', ['month' => $month->addMonth()->format('Y-m')]) }}">Next month</a>
        @endif
    </nav>

    <form method="GET" action="{{ route('calendar.index') }}">
        <label for="month">Choose a month</label>
        <input id="month" name="month" type="month" min="1900-01" max="2099-12" value="{{ $month->format('Y-m') }}" required>
        <p><button type="submit">Show month</button></p>
    </form>

    <div class="calendar-scroll" role="region" aria-label="Monthly events calendar" tabindex="0">
        <table class="calendar">
            <caption>{{ $month->format('F Y') }}</caption>
            <thead>
                <tr>
                    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $weekday)
                        <th scope="col">{{ $weekday }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($weeks as $week)
                    <tr>
                        @foreach ($week as $day)
                            <td @class([
                                'outside-month' => $day['date']->format('Y-m') !== $month->format('Y-m'),
                                'today' => $day['date']->isSameDay($today),
                            ])>
                                <time datetime="{{ $day['date']->toDateString() }}" @if ($day['date']->isSameDay($today)) aria-current="date" @endif>
                                    {{ $day['date']->format('j') }}
                                </time>
                                @foreach ($day['events'] as $event)
                                    <a class="calendar-event" href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                                @endforeach
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <section aria-labelledby="upcoming-heading">
        <h2 id="upcoming-heading">Upcoming events</h2>
        @forelse ($upcomingEvents as $event)
            @include('events.partials.summary')
        @empty
            <p>No upcoming events have been published.</p>
        @endforelse
        {{ $upcomingEvents->links() }}
    </section>

    <section aria-labelledby="ongoing-heading">
        <h2 id="ongoing-heading">Happening now</h2>
        @forelse ($ongoingEvents as $event)
            @include('events.partials.summary')
        @empty
            <p>No events are happening right now.</p>
        @endforelse
        {{ $ongoingEvents->links() }}
    </section>

    <section aria-labelledby="past-heading">
        <h2 id="past-heading">Past events</h2>
        @forelse ($pastEvents as $event)
            @include('events.partials.summary')
        @empty
            <p>No past events have been published.</p>
        @endforelse
        {{ $pastEvents->links() }}
    </section>

    <section aria-labelledby="news-heading">
        <h2 id="news-heading">News</h2>
        @forelse ($newsPosts as $newsPost)
            <article>
                <h3><a href="{{ route('news.show', $newsPost) }}">{{ $newsPost->title }}</a></h3>
                <p><time datetime="{{ $newsPost->published_at->toIso8601String() }}">{{ $newsPost->published_at->setTimezone($timezone)->format('d M Y') }}</time></p>
                <p>{{ \Illuminate\Support\Str::limit($newsPost->body, 200) }}</p>
            </article>
        @empty
            <p>No news has been published yet.</p>
        @endforelse
        {{ $newsPosts->links() }}
    </section>
@endsection
