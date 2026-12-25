@extends('layouts.app')

@section('content')
    <article class="bg-white rounded shadow p-4 mb-4">
        <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
        <p class="text-sm text-gray-500 mb-3">{{ $post->category->name }} · {{ $post->user->name }}</p>
        <p class="whitespace-pre-line">{{ $post->body }}</p>
    </article>

    <h2 class="font-semibold mb-2">Comments</h2>
    @forelse ($post->comments as $comment)
        <div class="bg-white rounded p-3 mb-2">
            <p class="text-sm text-gray-500">{{ $comment->user->name }}</p>
            <p>{{ $comment->body }}</p>
            @can('delete', $comment)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 text-sm">Delete</button>
                </form>
            @endcan
        </div>
    @empty
        <p>No comments yet.</p>
    @endforelse

    @if ($post->status === 'published')
        @auth
            <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-4 space-y-2">
                @csrf
                <textarea name="body" placeholder="Write a comment" class="border rounded p-2 w-full">{{ old('body') }}</textarea>
                <button class="bg-blue-600 text-white rounded px-4 py-2">Post comment</button>
            </form>
        @else
            <p class="mt-4"><a href="{{ route('login') }}" class="text-blue-600">Log in</a> to comment.</p>
        @endauth
    @endif
@endsection