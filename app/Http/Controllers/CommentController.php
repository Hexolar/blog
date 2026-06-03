<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $blogId)
    {
        $validated = $request->validate([
            'username' => ['required', 'max:16'],
            'body'     => ['required', 'max:200'],
        ]);

        $validated['blog_id'] = $blogId;
        Comment::create($validated);

        return redirect("/blogs/{$blogId}");
    }

    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'username' => ['required', 'max:16'],
            'body'     => ['required', 'max:200'],
        ]);

        $comment->username = $validated['username'];
        $comment->body     = $validated['body'];
        $comment->save();

        return redirect("/blogs/{$comment->blog_id}");
    }

    public function destroy(Comment $comment)
    {
        $blogId = $comment->blog_id;
        $comment->delete();
        return redirect("/blogs/{$blogId}");
    }
}