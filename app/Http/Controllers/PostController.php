<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Events\NotificationEvent;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Read: Display all posts (Newest first)
     */
    public function index()
    {
        // Fetch all posts with user relation to display names/photos
        $posts = Post::with('user')->latest()->get();
        return view('dashboard', compact('posts'));
    }

    /**
     * Create: Store a new post and trigger Pusher notification
     */
    public function store(Request $request)
    {
        $request->validate(['content' => 'required']);


        auth()->user()->posts()->create([
            'content' => $request->content,
            'image' => $request->hasFile('image') ? $request->file('image')->store('posts', 'public') : null,
        ]);

        // Dispatch a real-time notification to all users
        // Using '0' as the recipient ID to indicate a broadcast or general notification
        event(new \App\Events\NotificationEvent(
            auth()->user()->name . " just shared a new post!", // Notification message
            receiverId: 0 // Target user ID (0 for global/public notification)
        ));

        return back()->with('success', 'Post shared successfully!');
    }
    /**
     * Update: Edit an existing post
     */
    public function update(Request $request, Post $post)
    {
        if (auth()->id() !== $post->user_id) {
            abort(403);
        }

        $request->validate([
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                \Storage::disk('public')->delete($post->image);
            }
            $post->image = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'content' => $request->content,
            'image' => $post->image,
        ]);

        return redirect('/dashboard')->with('success', 'Post Updated Successfully!');
    }

    /**
     * Delete: Remove post and its image
     */
    public function destroy($id)

    {
        $post = Post::findOrFail($id);

        // التأكد من الصلاحية
        if (auth()->id() !== $post->user_id) {
            abort(403);
        }

        if ($post->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect('/dashboard')->with('success', 'Post Deleted!');
    }
    /**
     * Show edit form
     */
    public function edit(Post $post)
    {
        if (auth()->id() !== $post->user_id) {
            abort(403);
        }
        return view('edit', compact('post'));
    }
}
