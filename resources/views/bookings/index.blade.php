<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My bookings | Swap & Go</title>
    @vite('resources/js/app.js')
</head>
<body>
    <main>
        <h1>My bookings</h1>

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
                    <p data-booking-status>Status: Expired</p>
                @else
                    <p data-booking-status>Status: {{ ucfirst($booking->status) }}</p>
                @endif
                @if ($booking->status === 'active' && $booking->expires_at->gt(now()))
                    @can('cancel', $booking)
                        <button type="button"
                                data-booking-action="cancel"
                                data-booking-url="{{ route('bookings.cancel', ['booking' => $booking]) }}">
                            Cancel booking
                        </button>
                        <p data-booking-message role="status" aria-atomic="true"></p>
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
