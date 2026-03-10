<?php

use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use App\Events\NotificationEvent;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Redirect to dashboard if logged in, otherwise show the welcome page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    // هنا الـ Middleware بيستخدم jetstream.auth_session. ده معناه إنه بيفتح Session وبيشيك على الـ Cookies. عشان كدة المتصفح بيفضل "فاكرك" طول ما إنتي فاتحة التابة.
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Main authenticated dashboard
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');

    // Post management (Create, Update, Delete)
    Route::resource('posts', PostController::class)->except(['index']);
    Route::get('/delete-post/{id}', [PostController::class, 'destroy'])->name('posts.forceDelete');
    Route::post('/update-post/{post}', [PostController::class, 'update'])->name('posts.forceUpdate');

    // Post interactions: Likes and Comments
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

    // Search and User Profiles
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/user/profile/{user}', [UserController::class, 'show'])->name('profile.user.show');

    // Connection system and Notifications
    Route::post('/connect/{user}', [UserController::class, 'sendRequest'])->name('connect.send');
    Route::post('/connect/accept/{connection}', [UserController::class, 'acceptRequest'])->name('connect.accept');
    Route::post('/connect/reject/{connection}', [UserController::class, 'rejectRequest'])->name('connect.reject');
    Route::get('/notifications', [UserController::class, 'notifications'])->name('notifications.index');

    // Real-time notification test via Pusher
    Route::get('/send-test', function () {
        event(new \App\Events\NotificationEvent('Hello Mona! Real-time is working!'));
        return "Done!";
    });

    // Display the list of authenticated user's friends
    Route::get('/friends', [UserController::class, 'friends'])
        ->name('friends.index')
        ->middleware('auth');

    // View public profile of any user by ID
    Route::get('/user/profile/{id}', [UserController::class, 'showPublicProfile'])
        ->name('user.public.profile')
        ->middleware('auth');
});
