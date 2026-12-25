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
        </div>
    @empty
        <p>No comments yet.</p>
    @endforelse
@endsection