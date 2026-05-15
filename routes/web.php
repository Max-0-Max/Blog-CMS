<?php
use App\Http\Controllers\PostController;
use App\Http\Controllers\RssController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;
 
// ── Public Blog ───────────────────────────────────────────────
Route::get('/', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('blog.show');
Route::get('/feed', [RssController::class, 'feed'])->name('rss');
 
// ── Admin Area ────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
 
    Route::get('/', fn() => redirect()->route('admin.posts.index'));
 
    // Posts CRUD
    Route::resource('posts', Admin\PostController::class);
    Route::post('posts/{id}/restore', [Admin\PostController::class, 'restore'])
         ->name('posts.restore');
 
    // Categories CRUD
    Route::resource('categories', Admin\CategoryController::class)
         ->except(['show']);
    
         //
 
    // Comments moderation
    Route::get('comments', [Admin\CommentController::class, 'index'])
         ->name('comments.index');
    // Route::patch('comments/{comment}/approve', [Admin\CommentController::class, 'approve'])
    //      ->name('comments.approve');
    Route::delete('comments/{comment}', [Admin\CommentController::class, 'destroy'])
         ->name('comments.destroy');

    // //Admin Comment
    // Route::patch('comments/{comment}/approve', [Admin\CommentController::class, 'approve'])
    //  ->name('admin.comments.approve');
    // Route::delete('comments/{comment}', [Admin\CommentController::class, 'destroy'])
    //     ->name('admin.comments.destroy');
        
});
 
require __DIR__.'/auth.php';
 