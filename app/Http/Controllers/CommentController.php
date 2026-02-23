<?php

namespace App\Http\Controllers;

use App\Events\NotificationEvent;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // $post = Post::findOrFail($postId);
        $request->validate(['body' => 'required']);

        $post->comments()->create([
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);
        // Notify the post owner about the new comment
        // Only send the notification if the commenter is not the post owner
        if ($post->user_id !== auth()->id()) {
            event(new \App\Events\NotificationEvent(
                auth()->user()->name . " commented on your post: " . substr($request->body, 0, 20) . "...", // Notification message with a preview of the comment
                $post->user_id // The post owner's ID as the recipient
            ));
        }
        return back();
    }
}
