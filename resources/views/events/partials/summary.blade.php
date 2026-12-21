<article>
    <h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3>
    <p>
        <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->setTimezone($timezone)->format('d M Y, H:i T') }}</time>
        &ndash;
        <time datetime="{{ $event->ends_at->toIso8601String() }}">{{ $event->ends_at->setTimezone($timezone)->format('d M Y, H:i T') }}</time>
    </p>
    <p>{{ $event->location }}</p>
</article>
