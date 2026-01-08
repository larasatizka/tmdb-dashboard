<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\MovieSyncController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/movies', [MovieController::class, 'index']);
Route::post('/movies', [MovieController::class, 'store']);
Route::put('/movies/{id}', [MovieController::class, 'update']);
Route::delete('/movies/{id}', [MovieController::class, 'destroy']);

Route::post('/movies/sync', [MovieSyncController::class, 'sync']);
Route::get('/sync/last', function () {
    return \App\Models\SyncLog::where('type', 'tmdb_movies')->first();
});
Route::post('/genres/sync', [GenreController::class, 'sync']);
Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/sync', [GenreController::class, 'sync']);
Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);




