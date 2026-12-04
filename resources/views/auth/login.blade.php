
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Swap & Go</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100 p-6">

    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-sm">

        <h1 class="text-3xl font-bold text-green-900">
            Welcome back.
        </h1>

        <p class="mt-2 mb-6 text-gray-500">
            Log in to Swap & Go.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}"
                       autocomplete="email" required
                       class="mt-1 w-full rounded-lg border p-3">
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password"
                       autocomplete="current-password" required
                       class="mt-1 w-full rounded-lg border p-3">
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit"
                    class="w-full rounded-lg bg-green-900 p-3 font-semibold text-white hover:bg-green-800">
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-sm">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-green-800 underline">
                Register
            </a>
        </p>

    </main>
</body>
</html>
