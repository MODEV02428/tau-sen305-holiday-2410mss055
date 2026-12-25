<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <nav class="bg-white shadow p-4">
        <a href="{{ route('home') }}" class="text-xl font-bold">My Blog</a>
    </nav>
    <main class="max-w-3xl mx-auto p-4">
        @yield('content')
    </main>
</body>
</html>