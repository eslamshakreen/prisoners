<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrisonerController;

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

require __DIR__ . '/auth.php';


Route::middleware('auth')->group(function () {
    Route::get('/prisoners', [PrisonerController::class, 'index'])->name('prisoners.index');
    Route::middleware('role:admin,super_admin')->group(function () {
        Route::get('/prisoners/create', [PrisonerController::class, 'create'])->name('prisoners.create');
        Route::post('/prisoners', [PrisonerController::class, 'store'])->name('prisoners.store');
        Route::get('/prisoners/{id}', [PrisonerController::class, 'show'])->name('prisoners.show');
    });
    Route::middleware('super_admin')->group(function () {
        Route::get('/prisoners/{id}/edit', [PrisonerController::class, 'edit'])->name('prisoners.edit');
        Route::put('/prisoners/{id}', [PrisonerController::class, 'update'])->name('prisoners.update');
        Route::delete('/prisoners/{id}', action: [PrisonerController::class, 'destroy'])->name('prisoners.destroy');

    });

});

