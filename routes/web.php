<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});









Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::resource('cards', CardController::class)->except(['show']);
    Route::post('/cards/{card}/archive', [CardController::class, 'archive'])->name('cards.archive');
});

    Route::resource('cards', CardController::class);
    Route::post('cards/{card}/archive', [CardController::class, 'archive'])->name('cards.archive');
;

// Админка
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/cards', [AdminController::class, 'index'])->name('cards.index');
        Route::post('/cards/{card}/approve', [AdminController::class, 'approve'])->name('cards.approve');
        Route::post('/cards/{card}/reject', [AdminController::class, 'reject'])->name('cards.reject');
    });





Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
