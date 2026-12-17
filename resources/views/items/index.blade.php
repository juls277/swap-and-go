<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Browse donations | Swap & Go</title>
    @vite('resources/js/app.js')
</head>
<body>
    <main>
        <h1>Browse donations</h1>

        @forelse ($items as $item)
            <article>
                <h2>{{ $item->title }}</h2>
                <img src="{{ route('items.photo', ['item' => $item]) }}"
                     alt="{{ $item->title }}"
                    width="300"
                    loading="lazy"
                    >
                <p>{{ $item->description }}</p>

                @if ($item->is_reserved)
                <p>Reserved</p>
                
                @else
                    <p data-booking-status>Available</p>

                    @auth
                        <button type="button"
                                data-booking-action="reserve"
                                data-booking-url="{{ route('bookings.store', ['item' => $item]) }}">
                            Book this item
                        </button>
                        <p data-booking-message role="status" aria-atomic="true"></p>
                    @else
                        <a href="{{ route('login') }}">Log in to book</a>
                    @endauth
                @endif
            </article>
            <hr>
        @empty
            <p>No approved donations are available to browse yet.</p>
        @endforelse

        {{ $items->links() }}

        <p>
            <a href="{{ route('items.create') }}">Donate an item</a>
        </p>
    </main>
</body>
</html>
