<?php

namespace App\Http\Controllers;

use App\Models\Posts\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('comments')->get();

        return response()->json($posts, 200);
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post = Post::create($validated);

        return response()->json($post->load('comments'), 200);
    }

    public function show(Post $post)
    {
        return response()->json($post->load('comments'), 200);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return response()->json([
            'message' => 'Post Updated Succesfully!',
            'data' => $post,
        ], 200);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'message' => 'Post deleted succesfully!'
        ], 200);
    }
}
