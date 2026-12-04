<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate an item | Swap & Go</title>
</head>
<body>
    <main>
        <h1>Donate an item</h1>
        <p>Submitted items will be reviewed by a moderator.</p>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div role="alert">
                <p>Please correct the following:</p>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('items.store') }}"
            enctype="multipart/form-data"
        >
            @csrf

            <p>
                <label for="title">Title</label><br>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    maxlength="255"
                    required
                >
            </p>

            <p>
                <label for="description">Description</label><br>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="5000"
                    required
                >{{ old('description') }}</textarea>
            </p>

            <p>
                <label for="photo">Photo</label><br>
                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    required
                >
                <br>
                <small>JPEG, PNG, or WebP. Maximum size: 2 MB.</small>
            </p>

            <button type="submit">Submit donation</button>
        </form>

        <p>
            <a href="{{ route('dashboard') }}">Back to dashboard</a>
        </p>
    </main>
</body>
</html>