<?php

use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\PostsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use Illuminate\Session\Store;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\DmController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('welcome to');
});

Route::get('/home', function () {
    return view('welcome_one');
});

Auth::routes();

Route::group(['middleware' => 'auth'], function()
{
    Route::get('/', [HomeController::class, 'index'])->name('index');
    Route::get('/people', [HomeController::class, 'search'])->name('search');

    // POST
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{id}/show', [PostController::class, 'show'])->name('posts.show');
    Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/posts/{id}/update', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}/destroy', [PostController::class, 'destroy'])->name('posts.destroy');

    // COMMENT
    Route::post('/comments/{post_id}/store', [CommentController::class, 'store'])->name('comment.store');
    Route::delete('comments/{id}/destroy', [CommentController::class, 'destroy'])->name('comments.destroy');

    // PROFILE
    Route::get('/profile/{id}/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    //LIKE
    Route::post('/like/{post_id}/store', [LikeController::class, 'store'])->name('like.store');
    Route::delete('/like/{post_id}/destroy', [LikeController::class, 'destroy'])->name('like.destroy');

    // FOLLOW 
    Route::post('/follow/{user_id}/store', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('/follow/{user_id}/destroy', [FollowController::class, 'destroy'])->name('follow.destroy');


    Route::get('/profile/{id}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/profile/{id}/followings', [ProfileController::class, 'followings'])->name('profile.followings');

    // CATEGORY
    Route::get('/categories/{id}/show',[CategoryController::class,'show'])->name('category.show');
    // STORY
    Route::post('story/store', [StoryController::class, 'store'])->name('story.store');
    // Direct Message
    Route::get('/dm',[DmController::class,'index'])->name('dm.index');
    Route::get('/dm/{user_id}',[DmController::class,'show'])->name('dm.show');
    Route::post('/dm/{user_id}/store',[DmController::class,'store'])->name('dm.store');
    Route::get('/dm/{user_id}/messages',[DmController::class,'messages'])->name('dm.messages');

    // ADMIN
    Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function()
    {
        // USER
        Route::get('/users', [UsersController::class, 'index'])->name('users');
        Route::delete('/users/{id}/deactivate', [UsersController::class, 'deactivate'])->name('users.deactivate');
        Route::patch('/users/{id}/activate', [UsersController::class, 'activate'])->name('users.activate');

        // POST
        Route::get('/posts', [PostsController::class, 'index'])->name('posts');
        Route::delete('posts/{id}/hide', [PostsController::class, 'hide'])->name('posts.hide');
        Route::patch('posts/{id}/unhide', [PostsController::class, 'unhide'])->name('posts.unhide');

        // CATEGORY
        Route::get('/categories', [CategoriesController::class, 'index'])->name('categories');
        Route::post('/categories/store', [CategoriesController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{id}/update', [CategoriesController::class, 'update'])->name('categories.update');
        Route::delete('categories/{id}/destroy', [CategoriesController::class, 'destroy'])->name('categories.destroy');
    }
    );
}
);

