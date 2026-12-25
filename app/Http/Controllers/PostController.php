<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;

class PostController extends Controller
{
    public function mine()
    {
        $posts = auth()->user()->posts()->latest()->paginate(10);

        return view('posts.mine', compact('posts'));
    }

    public function create()
    {
        return view('posts.form', ['post' => new Post, 'categories' => Category::all()]);
    }

    public function store(PostRequest $request)
    {
        $request->user()->posts()->create($request->validated());

        return redirect()->route('posts.mine')->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        return view('posts.form', ['post' => $post, 'categories' => Category::all()]);
    }

    public function update(PostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return redirect()->route('posts.mine')->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.mine')->with('success', 'Post deleted.');
    }
}