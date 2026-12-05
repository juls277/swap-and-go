<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review donations | Swap & Go</title>
</head>
<body>
    <main>
        <h1>Pending donations</h1>
            @if (session('success'))
            <p role="status">{{ session('success') }}</p>
            @endif

            @error('status')
            <p role="alert">{{ $message }}</p>
            @enderror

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

                <form method="POST" action="{{ route('moderation.review', ['item' => $item]) }}">

                @csrf
                @method('PATCH')

                <button type="submit" name="status" value="approved">
                    Approve
                </button>

                <button type="submit" name="status" value="rejected">
                Reject
                </button>
            </form>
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