<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\HomeController;

// Beranda atau halaman utama setelah login
Route::get('/', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

// Dashboard
Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grup route yang membutuhkan login
Route::middleware('auth')->group(function () {
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tasks CRUD
    Route::resource('tasks', TaskController::class)->names([
        'index'   => 'tasks.index',
        'create'  => 'tasks.create',
        'store'   => 'tasks.store',
        'show'    => 'tasks.show',
        'edit'    => 'tasks.edit',
        'update'  => 'tasks.update',
        'destroy' => 'tasks.destroy',
    ]);
});

require __DIR__.'/auth.php';
