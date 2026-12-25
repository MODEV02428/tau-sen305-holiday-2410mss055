@extends('layouts.app')

@section('content')
    <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-2 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts" class="border rounded p-2 flex-1">
        <select name="category" class="border rounded p-2">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white rounded px-4 py-2">Search</button>
    </form>

    @forelse ($posts as $post)
        <article class="bg-white rounded shadow p-4 mb-4">
            <a href="{{ route('posts.show', $post) }}" class="text-lg font-semibold text-blue-700">{{ $post->title }}</a>
            <p class="text-sm text-gray-500">{{ $post->category->name }} · {{ $post->user->name }} · {{ $post->published_at?->format('d M Y') }}</p>
            <p>{{ Str::limit($post->body, 120) }}</p>
        </article>
    @empty
        <p>No posts found.</p>
    @endforelse

    {{ $posts->links() }}
@endsection