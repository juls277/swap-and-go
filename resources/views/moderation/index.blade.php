<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Review donations | Swap & Go</title>
    @vite('resources/js/app.js')
</head>
<body>
    <main>
        <h1>Pending donations</h1>

        @forelse ($items as $item)
            <article>
                <h2>{{ $item->title }}</h2>
                <img src="{{ route('moderation.photo', ['item' => $item]) }}"
                 alt="{{ $item->title }}"
                 width="300"
                loading="lazy"
                >
                <p>{{ $item->description }}</p>
                <p>Donated by: {{ $item->user->name }}</p>
                <p data-review-status>Status: Pending</p>

                <div data-review-actions data-review-url="{{ route('moderation.review', ['item' => $item]) }}">
                    <button type="button" value="approved">Approve</button>
                    <button type="button" value="rejected">Reject</button>
                </div>
                <p data-review-message role="status" aria-atomic="true"></p>
            </article>
            <hr>
        @empty
            <p>No donations are waiting for review.</p>
        @endforelse

        {{ $items->links() }}

        <p>
            <a href="{{ route('dashboard') }}">Back to dashboard</a>
        </p>
    </main>
</body>
</html>
