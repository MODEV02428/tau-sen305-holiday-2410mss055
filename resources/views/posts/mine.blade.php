@extends('layouts.app')

@section('content')
    <a href="{{ route('posts.create') }}" class="inline-block bg-blue-600 text-white rounded px-4 py-2 mb-4">New post</a>

    @forelse ($posts as $post)
        <div class="bg-white rounded shadow p-4 mb-3">
            <a href="{{ route('posts.show', $post) }}" class="font-semibold">{{ $post->title }}</a>
            <p class="text-sm text-gray-500">{{ $post->status }}</p>
            <div class="flex gap-3">
                <a href="{{ route('posts.edit', $post) }}" class="text-blue-600">Edit</a>
                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p>You have no posts yet.</p>
    @endforelse

    {{ $posts->links() }}
@endsection