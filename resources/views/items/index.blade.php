<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse donations | Swap & Go</title>
</head>
<body>
    <main>
        <h1>Browse donations</h1>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        @error('booking')
            <p role="alert">{{ $message }}</p>
        @enderror

        @forelse ($items as $item)
            <article>
                <h2>{{ $item->title }}</h2>
                <img src="{{ route('items.photo', ['item' => $item]) }}"
                     alt="{{ $item->title }}"
                    width="300"
                    loading="lazy"
                    >
                <p>{{ $item->description }}</p>

                @if ($item->is_collected)
                    <p>Collected</p>
                @elseif ($item->is_reserved)
                    <p>Reserved</p>
                @else
                    <p>Available</p>

                    @auth
                        <form method="POST"
                              action="{{ route('bookings.store', ['item' => $item]) }}">
                            @csrf

                            <button type="submit">Book this item</button>
                        </form>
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
