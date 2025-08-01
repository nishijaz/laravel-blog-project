<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/force-logout', function () {
    Auth::logout();
    return redirect('/');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return view('admin.dashboard');
    } elseif ($user->role === 'user') {
        return view('user.dashboard');
    } else {
        abort(403, 'Unauthorized');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

//user panel route
Route::middleware(['auth', 'role:2'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [BlogController::class, 'index'])->name('dashboard');

    // Blog list
    Route::get('/blogs', function () {
        return view('user.blogList');
    })->name('blogs');

    // Create blog
    Route::get('/blogs/create', function () {
        return view('user.createBlog');
    })->name('blogs.create');

    // Edit blog
    Route::get('/blogs/{id}/edit', function ($id) {
        return view('user.editBlog', ['id' => $id]);
    })->name('blogs.edit');

    // store blog
    Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');   
    


});

require __DIR__.'/auth.php';
