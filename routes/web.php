<?php

use App\Http\Controllers\Blog\Admin\CategoryController;
use App\Http\Controllers\Blog\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::group(['prefix' => 'blog', 'as' => 'blog.'], function () {
    Route::resource('posts', PostController::class);
});

Route::group(['prefix' => 'admin/blog', 'as' => 'admin.blog.'], function () {
    Route::get('categories/page/{page?}', [CategoryController::class, 'index'])
        ->name('categories.paginated')
        ->where('page', '[0-9]+');
    Route::get('posts/page/{page?}', [\App\Http\Controllers\Blog\Admin\PostController::class, 'index'])
        ->name('posts.paginated')
        ->where('page', '[0-9]+');

    Route::resource('categories', CategoryController::class);
    Route::resource('posts', \App\Http\Controllers\Blog\Admin\PostController::class);
});

require __DIR__.'/auth.php';
