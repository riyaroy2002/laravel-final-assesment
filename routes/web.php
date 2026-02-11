<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('/profile'   , [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile' , [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    Route::middleware(['role:Admin'])->group(function () {

        Route::get('/categories'             , [CategoriesController::class, 'index'])->name('categories.index');
        Route::get('/categories/create'      , [CategoriesController::class, 'create'])->name('categories.create');
        Route::post('/categories/store'      , [CategoriesController::class, 'store'])->name('categories.store');
        Route::get('/categories/edit/{id}'   , [CategoriesController::class, 'edit'])->name('categories.edit');
        Route::post('/categories/update/{id}', [CategoriesController::class, 'update'])->name('categories.update');
        Route::post('/categories/delete/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

    });

    Route::middleware(['role:Admin|User'])->group(function () {
        Route::get('/posts'             , [PostController::class, 'index'])->name('posts.index');
        Route::get('/posts/create'      , [PostController::class, 'create'])->name('posts.create');
        Route::post('/posts/store'      , [PostController::class, 'store'])->name('posts.store');
        Route::get('/posts/edit/{id}'   , [PostController::class, 'edit'])->name('posts.edit');
        Route::post('/posts/update/{id}', [PostController::class, 'update'])->name('posts.update');
        Route::post('/posts/delete/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
    });

});

require __DIR__.'/auth.php';
