@extends('layouts.community', ['pageTitle' => $newsPost->title])

@section('content')
    <h1>{{ $newsPost->title }}</h1>
    <p>Published <time datetime="{{ $newsPost->published_at->toIso8601String() }}">{{ $newsPost->published_at->setTimezone($timezone)->format('d M Y, H:i T') }}</time></p>
    <p class="preserve-lines">{{ $newsPost->body }}</p>
    <p><a href="{{ route('calendar.index') }}">Back to calendar and news</a></p>
@endsection
