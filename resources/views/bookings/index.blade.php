<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My bookings | Swap & Go</title>
</head>
<body>
    <main>
        <h1>My bookings</h1>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        @error('booking')
            <p role="alert">{{ $message }}</p>
        @enderror

        @forelse ($bookings as $booking)
            <article>
                <h2>{{ $booking->item->title }}</h2>

                <p>
                    Pickup deadline:
                    {{ $booking->expires_at->format('d M Y H:i T') }}
                </p>

                @if (
                    $booking->status === 'active'
                    && $booking->expires_at->lte(now())
                )
                    <p>Status: Expired</p>
                @else
                    <p>Status: {{ ucfirst($booking->status) }}</p>
                @endif
                @if ( $booking->status === 'active'&& $booking->expires_at->gt(now()))
                 @can('cancel', $booking)
                <form method="POST"
                action="{{ route('bookings.cancel', ['booking' => $booking]) }}">
                @csrf
             @method('PATCH')

            <button type="submit">Cancel booking</button>
        </form>
    @endcan
@endif
            </article>
            <hr>
        @empty
            <p>You have no bookings yet.</p>
        @endforelse

        {{ $bookings->links() }}

        <p><a href="{{ route('items.index') }}">Browse donations</a></p>
        <p><a href="{{ route('dashboard') }}">Back to dashboard</a></p>
    </main>
</body>
</html>