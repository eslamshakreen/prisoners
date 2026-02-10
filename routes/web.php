<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrisonerController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/prisoners', function () {
//     return view('prisoners.index');
// });

Route::get('/prisoners', [PrisonerController::class, 'index']);
Route::get('/prisoners/search', [PrisonerController::class, 'search']);
Route::get('/prisoners/create', [PrisonerController::class, 'create']);
Route::post('/prisoners', [PrisonerController::class, 'store']);

Route::get('/prisoners/{id}/edit', [PrisonerController::class, 'edit']);
Route::put('/prisoners/{id}', [PrisonerController::class, 'update']);
Route::delete('/prisoners/{id}', [PrisonerController::class, 'destroy']);