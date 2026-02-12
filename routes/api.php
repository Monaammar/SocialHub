<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;


// Protecting all post routes with Sanctum
// Route::middleware('auth:sanctum')->group(function () {
//     // عرض كل البوستات
//     Route::get('/posts', [PostController::class, 'index']);
    
//     // إضافة بوست جديد
//     Route::post('/posts', [PostController::class, 'store']);
    
//     // عرض بوست واحد محدد بالـ ID
//     Route::get('/posts/{id}', [PostController::class, 'show']);
    
//     // حذف بوست معين
//     Route::delete('/posts/{id}', [PostController::class, 'destroy']);
// });
// Instead of all the above, we can just write:

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('posts', PostController::class);
});