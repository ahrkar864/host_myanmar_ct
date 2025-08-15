<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\API\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/





// routes/api.php

// Public routes
Route::post('/register', [AuthController::class, "register"]);
Route::post('/login', [AuthController::class, "login"]);



// Authenticated routes
Route::middleware('auth:api')->group(function () {
    // Route::resource('user', UserController::class);
    Route::post('/movies', [MovieController::class, 'store']);
    Route::get('/movies', [MovieController::class, 'index']);
    Route::delete('/movies/{id}', [MovieController::class, 'destroy']);
    Route::get('/movies/{id}/edit', [MovieController::class, 'edit']);
    Route::put('/movies/{id}', [MovieController::class, 'update']);


});

Route::get('/public-movies', [MovieController::class, 'publicIndex']);
Route::get('/movies/{id}', [MovieController::class, 'show']);

Route::post('/movies/{id}/comments', [CommentController::class, 'store']);