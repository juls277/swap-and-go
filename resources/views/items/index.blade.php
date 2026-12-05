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

        @forelse ($items as $item)
            <article>
                <h2>{{ $item->title }}</h2>
                <img src="{{ route('items.photo', ['item' => $item]) }}"
                     alt="{{ $item->title }}"
                    width="300"
                    loading="lazy"
                    >
                <p>{{ $item->description }}</p>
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