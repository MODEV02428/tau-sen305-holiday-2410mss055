<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Source Sans 3', sans-serif; background: #f3f6fc; font-size: 1.05rem; }
        h1, h2, article a, nav .brand { font-family: 'Merriweather', serif; }
        body h1, body h2, body article a { color: #0b2a6f; }
        body nav { background: #0b2a6f; color: #fff; border-bottom: 6px solid #c8102e; }
        body nav .brand { color: #ffcc00; }
        body nav .text-red-600 { color: #ffcc00; }
        body main .bg-white { border-top: 4px solid #ffcc00; border-radius: 12px; }
        body article { transition: transform .2s, box-shadow .2s; }
        body article:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(11,42,111,.15); }
        body .bg-blue-600 { background: #c8102e; font-weight: 600; }
        body .bg-blue-600:hover { background: #0b2a6f; }
        body .text-blue-600 { color: #0b2a6f; font-weight: 600; }
    </style>
</head>
<body class="text-gray-900">
    <nav class="shadow p-4 flex flex-wrap justify-between gap-3">
        <a href="{{ route('home') }}" class="brand text-xl font-bold">My Blog</a>
        <div class="flex gap-4 items-center">
            @auth
                <a href="{{ route('posts.mine') }}">My posts</a>
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>
    <main class="max-w-3xl mx-auto p-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 rounded p-3 mb-4">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-800 rounded p-3 mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>