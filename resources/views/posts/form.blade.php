@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}" class="bg-white rounded shadow p-4 space-y-3">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif
        <input type="text" name="title" value="{{ old('title', $post->title) }}" placeholder="Title" class="border rounded p-2 w-full">
        <select name="category_id" class="border rounded p-2 w-full">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <textarea name="body" rows="8" placeholder="Write here" class="border rounded p-2 w-full">{{ old('body', $post->body) }}</textarea>
        <select name="status" class="border rounded p-2 w-full">
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
        </select>
        <button class="bg-blue-600 text-white rounded px-4 py-2">Save</button>
    </form>
@endsection