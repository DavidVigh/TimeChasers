<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarImageController;
use App\Http\Controllers\CircuitController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\RacelapController;
use App\Http\Controllers\RacelapWeatherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RacelapProofImageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// CIRCUITS 
Route::get("/circuits", [CircuitController::class, "index"]);
Route::get("/circuits/{id}", [CircuitController::class, "show"]);
Route::post('/circuits', [CircuitController::class, 'store']);
Route::put('/circuits/{id}', [CircuitController::class, 'update']);
Route::delete('/circuits/{id}', [CircuitController::class, 'destroy']);

// USERS
Route::get('/users', [UserController::class, 'index']);
Route::get("/users/{id}", [UserController::class, "show"]);
Route::put("/users/{id}", [UserController::class, "update"])->middleware('auth:sanctum');
Route::post("/users", [UserController::class, "store"]);
Route::delete("/users/{id}", [UserController::class, "destroy"]);
Route::put("/users/{id}/password", [UserController::class, "changePassword"])->middleware('auth:sanctum');

// REGISTER
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'show'])->middleware('auth:sanctum');

// RACELAPS
Route::get('/racelaps', [CircuitController::class, 'getAllCircuitsWithRacelaps'])->middleware('optional.auth');
Route::get('/circuits/{id}/racelaps/{rid}', [RacelapController::class, 'show'])->middleware('optional.auth');
Route::get('/racelaps/{id}', [RacelapController::class, 'getRacelap'])->middleware('optional.auth');
Route::get('/users/{id}/racelaps', [RacelapController::class, 'GetUserLaptimes']);
Route::post('/users/{id}/racelaps', [RacelapController::class, "store"])->name("racelap.post");
Route::put('/racelaps/{id}', [RacelapController::class, "update"])->middleware('auth:sanctum');
Route::put('/racelaps/{id}/status', [RacelapController::class, "updateStatus"])->middleware('auth:sanctum');
Route::delete('/racelaps/{id}', [RacelapController::class, "destroy"])->middleware('auth:sanctum');
Route::get('/users/{id}/pending-racelaps', [RacelapController::class, 'getUserPendingLaptimes']);
Route::delete('/racelaps/{id}/pending', [RacelapController::class, 'destroyPending'])->middleware('auth:sanctum');

// RACELAP WEATHER
Route::get('/racelaps/{rid}/weather', [RacelapWeatherController::class, 'show'])
    ->name('racelapWeather.show')
    ->whereNumber('rid')
    ->middleware('optional.auth');

Route::post('/racelaps/{rid}/weather', [RacelapWeatherController::class, 'store'])
    ->name('racelapWeather.store')
    ->whereNumber('rid')
    ->middleware('optional.auth');

Route::put('/racelapWeathers/{wid}', [RacelapWeatherController::class, 'update'])
    ->name('racelapWeather.update')
    ->whereNumber('wid')
    ->middleware('optional.auth');

Route::get('/racelapWeathers', [RacelapWeatherController::class, 'index']);

// CARS
Route::get('/users/{id}/cars', [CarController::class, "getUserCars"]);
Route::delete('/cars/{id}', [CarController::class, "destroy"])->middleware('auth:sanctum');
Route::post('/cars', [CarController::class, "store"])->middleware('auth:sanctum');
Route::put('/cars/{id}', [CarController::class, "update"])->middleware('auth:sanctum');
Route::get('/cars', [CarController::class, "index"]);
Route::get('/cars/{id}', [CarController::class, "show"]);

// COMMENTS
Route::post('/comments', [CommentController::class, 'store'])->middleware('auth:sanctum');
Route::delete('/comments/{id}', [CommentController::class, "destroy"])->middleware('auth:sanctum');
Route::put('/comments/{id}', [CommentController::class, "update"])->middleware('auth:sanctum');
Route::post('/comments/{id}/reactions', [CommentController::class, "reaction"])->middleware('auth:sanctum');

//carimage
Route::delete('/carimages/{id}', [CarImageController::class, "destroy"])->middleware('auth:sanctum');

//add
Route::post('/addUser', [UserController::class, "AddUser"])->middleware('auth:sanctum');

