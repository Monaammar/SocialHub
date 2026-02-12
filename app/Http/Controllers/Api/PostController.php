<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // عرض كل المنشورات
    public function index(): JsonResponse
    {
        $posts = Post::with('user')->latest()->get();
        return response()->json([
            'status' => true,
            'data' => $posts
        ], 200);
    }

    // إنشاء منشور جديد
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => auth()->id(), 
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'data' => $post
        ], 201);
    }

    // عرض منشور محدد
    public function show($id): JsonResponse
    {
        $post = Post::with('user')->find($id);
        if (!$post) {
            return response()->json(['status' => false, 'message' => 'Post not found'], 404);
        }
        return response()->json(['status' => true, 'data' => $post], 200);
    }

    // حذف منشور
    public function destroy($id): JsonResponse
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['status' => false, 'message' => 'Post not found'], 404);
        }
        if ($post->user_id !== auth()->id()) {
            return response()->json(['status' => false, 'message' => 'Forbidden'], 403);
        }
        $post->delete();
        return response()->json(['status' => true, 'message' => 'Post deleted successfully'], 200);
    }
}