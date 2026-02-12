<?php

namespace App\Http\Controllers;

use App\Events\NotificationEvent;
use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Post $post)
    {
        // Check if the authenticated user has already liked this post
        $like = $post->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            // If a like exists, remove it (Unlike)
            $like->delete();
        } else {
            // If no like exists, create a new record (Like)
            $post->likes()->create(['user_id' => auth()->id()]);
        }

        // Notify the post owner about the new like
        // Ensure the notification is only sent when someone else likes the post
        if ($post->user_id !== auth()->id()) {
            event(new \App\Events\NotificationEvent(
                auth()->user()->name . " liked your post!", // Notification message
                $post->user_id // Post owner's ID as the recipient
            ));
        }

        return back();
    }
}
