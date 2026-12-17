<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pickup confirmations | Swap & Go</title>
    @vite('resources/js/app.js')
</head>
<body>
    <main>
        <h1>Pickup confirmations</h1>

        <p>Only confirm pickup after handing the item to the borrower.</p>

        @forelse ($bookings as $booking)
            <article>
                <h2>{{ $booking->item->title }}</h2>

                <p>Booking reference: {{ $booking->id }}</p>
                <p>Borrower: {{ $booking->user->name }}</p>
                <p>
                    Pickup deadline:
                    {{ $booking->expires_at->format('d M Y H:i T') }}
                </p>

                <p data-booking-status>Status: Active</p>

                @can('giveout_item', $booking)
                    <button type="button"
                            data-booking-action="pickup"
                            data-booking-url="{{ route('moderation.bookings.confirm', ['booking' => $booking]) }}">
                        Confirm pickup
                    </button>
                    <p data-booking-message role="status" aria-atomic="true"></p>
                @endcan
            </article>
            <hr>
        @empty
            <p>No current bookings awaiting pickup.</p>
        @endforelse

        {{ $bookings->links() }}

        <p>
            <a href="{{ route('dashboard') }}">Back to dashboard</a>
        </p>
    </main>
</body>
</html>
