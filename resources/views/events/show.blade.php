@extends('layouts.community', ['pageTitle' => $event->title])

@section('content')
    <h1>{{ $event->title }}</h1>
    <p>
        <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->setTimezone($timezone)->format('d M Y, H:i T') }}</time>
        &ndash;
        <time datetime="{{ $event->ends_at->toIso8601String() }}">{{ $event->ends_at->setTimezone($timezone)->format('d M Y, H:i T') }}</time>
        ({{ $timezone }})
    </p>
    <p>Location: {{ $event->location }}</p>
    <p class="preserve-lines">{{ $event->description }}</p>

    <h2>Help organise this event</h2>
    @if ($application)
        <p class="notice" role="status">You have already applied to help organise this event.</p>
        <h3>Your motivation</h3>
        <p class="preserve-lines">{{ $application->motivation }}</p>
        @if ($application->skills)
            <h3>Your skills and interests</h3>
            <p class="preserve-lines">{{ $application->skills }}</p>
        @endif
    @elseif ($event->acceptsApplications())
        <p>Apply before {{ ($event->applications_close_at ?? $event->starts_at)->setTimezone($timezone)->format('d M Y, H:i T') }}.</p>
        <p><a href="{{ route('event-applications.create', $event) }}">Apply to help organise</a></p>
    @else
        <p>Applications for this event are closed.</p>
    @endif

    <p><a href="{{ route('calendar.index', ['month' => $event->starts_at->setTimezone($timezone)->format('Y-m')]) }}">Back to event calendar</a></p>
@endsection
