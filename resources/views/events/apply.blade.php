@extends('layouts.community', ['pageTitle' => 'Help organise an event'])

@section('content')
    <h1>Help organise {{ $event->title }}</h1>
    <p>Apply as {{ auth()->user()->name }} ({{ auth()->user()->email }}).</p>

    @error('event')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror

    @if ($application)
        <p class="notice" role="status">You have already applied to help organise this event.</p>
    @elseif (! $event->acceptsApplications())
        <p>Applications for this event are closed.</p>
    @else
        <p>Deadline: {{ ($event->applications_close_at ?? $event->starts_at)->setTimezone($timezone)->format('d M Y, H:i T') }}.</p>
        <form method="POST" action="{{ route('event-applications.store', $event) }}">
            @csrf
            <p>
                <label for="motivation">Why would you like to help organise this event?</label>
                <textarea id="motivation" name="motivation" rows="5" maxlength="2000" required
                          aria-invalid="{{ $errors->has('motivation') ? 'true' : 'false' }}"
                          @error('motivation') aria-describedby="motivation-error" @enderror>{{ old('motivation') }}</textarea>
                @error('motivation')
                    <span id="motivation-error" class="error" role="alert">{{ $message }}</span>
                @enderror
            </p>
            <p>
                <label for="skills">Skills or tasks you would like to contribute (optional)</label>
                <textarea id="skills" name="skills" rows="4" maxlength="2000"
                          aria-invalid="{{ $errors->has('skills') ? 'true' : 'false' }}"
                          @error('skills') aria-describedby="skills-error" @enderror>{{ old('skills') }}</textarea>
                @error('skills')
                    <span id="skills-error" class="error" role="alert">{{ $message }}</span>
                @enderror
            </p>
            <button type="submit">Submit application</button>
        </form>
    @endif

    <p><a href="{{ route('events.show', $event) }}">Back to event</a></p>
@endsection
