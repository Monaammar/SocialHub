<?php

namespace App\Http\Controllers;

use App\Events\NotificationEvent;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Connection;

class UserController extends Controller
{
    /**
     * Display the specified user's profile.
     */
    public function show(User $user)
    {
        // Fetch only the posts belonging to this specific user
        $posts = $user->posts()->latest()->get();

        return view('profile.user-profile', compact('user', 'posts'));
    }

    /**
     * Send a connection request to another user.
     */
    public function sendRequest(User $user)
    {
        // Check if a connection already exists between these two users
        // $exists = Connection::where(function ($query) use ($user) {
        //     $query->where('user_id', auth()->id())->where('friend_id', $user->id);
        // })->orWhere(function ($query) use ($user) {
        //     $query->where(column: 'user_id', $user->id)->where('friend_id', auth()->id());
        // })->first();

        // if (!$exists) {
        //     Connection::create([
        //         'user_id' => auth()->id(),
        //         'friend_id' => $user->id,
        //         'status' => 'pending',
        //     ]);
        // }

        // 888888888888888888888888888888888888888
        // 1. Check if a friendship connection already exists between the two users in either direction
        $exists = Connection::where(function ($query) use ($user) {
            // Scenario A: Current user sent a request to the other user
            $query->where('user_id', auth()->id())->where('friend_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            // Scenario B: The other user already sent a request to the current user
            $query->where('user_id', $user->id)->where('friend_id', auth()->id());
        })->first();

        // 2. If no prior connection is found, create a new pending request
        if (!$exists) {
            Connection::create([
                'user_id'   => auth()->id(),
                'friend_id' => $user->id,
                'status'    => 'pending',
            ]);
        }

        // 888888888888888888888888888888888888888

        // Trigger a real-time notification for the recipient
        // Passing the user ID as the second parameter for the event listener
        event(new \App\Events\NotificationEvent(
            auth()->user()->name . ' sent you a friend request!',
            $user->id
        ));

        return back()->with('status', 'Connection request sent!');
    }

    /**
     * Accept a pending connection request.
     */
    public function acceptRequest($id)
    {
        $connection = \App\Models\Connection::findOrFail($id);
        $connection->update(['status' => 'accepted']);

        // Send a real-time notification to the original sender to confirm acceptance
        event(new \App\Events\NotificationEvent(
            auth()->user()->name . " accepted your friend request!",
            $connection->user_id
        ));

        return back()->with('success', 'Connection accepted!');
    }

    /**
     * Reject or delete a connection request.
     */
    public function rejectRequest($id)
    {
        $connection = \App\Models\Connection::findOrFail($id);

        // 1. Send a real-time notification to the sender about the declination
        event(new \App\Events\NotificationEvent(
            auth()->user()->name . " declined your friend request.",
            $connection->user_id
        ));

        // 2. Delete the connection record from the database
        $connection->delete();

        // 3. Redirect back with an informative message
        return back()->with('info', 'Connection request declined.');
    }

    /**
     * Display a list of all accepted friends.
     */
    public function friends()
    {
        $userId = auth()->id();

        // Fetch connections that are 'accepted' where the current user is either the sender or the receiver
        $friends = \App\Models\Connection::where('status', 'accepted')
            ->where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->orWhere('friend_id', $userId);
            })
            ->get()
            ->map(function ($connection) use ($userId) {
                // Determine which user in the connection is the friend
                return $connection->user_id == $userId ? $connection->friend : $connection->user;
            });

        return view('friends.index', compact('friends'));
    }

    /**
     * Display pending connection requests and show notification count.
     */
    public function notifications()
    {
        // Fetch all pending requests where the current user is the recipient
        $requests = \App\Models\Connection::where('friend_id', auth()->id())
            ->where('status', 'pending')
            ->with('user')
            ->get();

        // Flash a notification message if there are pending requests
        if ($requests->count() > 0) {
            session()->flash('info', 'You have ' . $requests->count() . ' pending friend requests!');
        }

        return view('connections.notifications', compact('requests'));
    }

    /**
     * Show a public version of any user's profile.
     */
    public function showPublicProfile($id)
    {
        // Fetch the user by ID or return a 404 error if not found
        $user = \App\Models\User::findOrFail($id);

        return view('profile.public-show', compact('user'));
    }
}
