<?php

namespace App\Http\Controllers;

use App\Models\Comments\Comment;
use App\Models\Posts\Post;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request, Post $post = null)
    {
        if ($post) {
            $comments = $post->comments()->get();
        } else {
            $comments = Comment::with('post')->get();
        }

        return response()->json($comments, 200);
    }

    public function store(StoreCommentRequest $request, Post $post)
    {
        $data = $request->validated();

        $data['post_id'] = $post->id;


        $comment = Comment::create($data);

        return response()->json([
            'message' => 'Comment created succesfully!',
            'data' => $comment,
        ], 201);
    }

    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $data = $request->validated();
        $comment->update($data);

        return response()->json([
            'message' => 'Comment updated successfully!',
            'data' => $comment,
        ], 200);
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully!',
        ], 200);
    }
}
