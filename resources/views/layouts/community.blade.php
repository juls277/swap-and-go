<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Community' }} | Swap &amp; Go</title>
    @vite('resources/css/app.css')
    <style>
        .community { max-width: 75rem; margin: auto; padding: 1.5rem; font-family: sans-serif; line-height: 1.6; color: #172033; }
        .community h1 { font-size: 2rem; font-weight: bold; margin: 1rem 0; }
        .community h2 { font-size: 1.4rem; font-weight: bold; margin: 1.5rem 0 .5rem; }
        .community h3 { font-size: 1.15rem; font-weight: bold; }
        .community a { color: #174a9c; text-decoration: underline; }
        .community nav { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem; }
        .community p { margin: .6rem 0; }
        .community article { padding: 1rem 0; border-bottom: 1px solid #cbd5e1; }
        .community .calendar-scroll { overflow-x: auto; }
        .community .calendar { width: 100%; min-width: 42rem; border-collapse: collapse; table-layout: fixed; }
        .community .calendar caption { font-size: 1.3rem; font-weight: bold; padding: .5rem; }
        .community .calendar th, .community .calendar td { border: 1px solid #cbd5e1; padding: .5rem; vertical-align: top; }
        .community .calendar td { height: 7rem; }
        .community .calendar .outside-month { background: #f1f5f9; }
        .community .calendar .today { outline: 2px solid #174a9c; outline-offset: -2px; }
        .community .calendar-event { display: block; margin-top: .35rem; overflow-wrap: anywhere; }
        .community .notice { padding: .75rem; background: #eff6ff; border: 1px solid #174a9c; }
        .community .error { color: #9f1239; }
        .community .preserve-lines { white-space: pre-wrap; overflow-wrap: anywhere; }
        .community label { display: block; font-weight: bold; }
        .community input, .community textarea { display: block; width: 100%; max-width: 40rem; padding: .5rem; border: 1px solid #64748b; border-radius: .25rem; }
        .community button { padding: .5rem 1rem; border: 1px solid #174a9c; border-radius: .25rem; background: #174a9c; color: white; cursor: pointer; }
        .community :focus-visible { outline: 3px solid #b45309; outline-offset: 3px; }
    </style>
</head>
<body>
    <main class="community">
        <nav aria-label="Main navigation">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('calendar.index') }}">Calendar and news</a>
            <a href="{{ route('items.index') }}">Browse donations</a>
            <a href="{{ route('bookings.index') }}">My bookings</a>
        </nav>

        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
