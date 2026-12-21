<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Swap & Go</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main>
        <h1>Dashboard</h1>

        <p>Signed in as {{ auth()->user()->name }}</p>
        <p><a href="{{ route('calendar.index') }}">Calendar and news</a></p>
        <p><a href="{{ route('items.create') }}">Donate an item</a> </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">Log out</button>
        </form>
        @can('moderator')
        <p>
        <a href="{{ route('moderation.index') }}">Review donations</a>
        </p>
        <p>
    <a href="{{ route('moderation.bookings.index') }}">
        Confirm pickups
    </a>
</p>
        @endcan
        <p>
            <a href="{{ route('items.index') }}">Browse donations</a>
            </p>
        <p>
    <a href="{{ route('bookings.index') }}">My bookings</a>
</p>
    </main>
</body>
</html>
