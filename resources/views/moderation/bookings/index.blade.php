<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickup confirmations | Swap & Go</title>
</head>
<body>
    <main>
        <h1>Pickup confirmations</h1>

        <p>Only confirm pickup after handing the item to the borrower.</p>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        @error('booking')
            <p role="alert">{{ $message }}</p>
        @enderror

        @forelse ($bookings as $booking)
            <article>
                <h2>{{ $booking->item->title }}</h2>

                <p>Booking reference: {{ $booking->id }}</p>
                <p>Borrower: {{ $booking->user->name }}</p>
                <p>
                    Pickup deadline:
                    {{ $booking->expires_at->format('d M Y H:i T') }}
                </p>

                @can('giveout_item', $booking)
                    <form method="POST"
                          action="{{ route('moderation.bookings.confirm', ['booking' => $booking]) }}">
                        @csrf
                        @method('PATCH')

                        <button type="submit">Confirm pickup</button>
                    </form>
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