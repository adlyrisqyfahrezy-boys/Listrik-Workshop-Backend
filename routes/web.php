<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\MeteranController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\PerangkatPublicController;
use App\Http\Controllers\RecordKwhController;
use App\Http\Controllers\RuangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kwh-monitor', function () {
    return redirect('/kwh-monitor.html');
});

// Endpoint publik khusus baca untuk frontend KWh Monitor
Route::get('/public/perangkat', [PerangkatPublicController::class, 'index']);
Route::get('/public/record-kwh', [RecordKwhController::class, 'index']);
Route::post('/public/record-kwh', [RecordKwhController::class, 'store']);
Route::delete('/public/record-kwh/{recordKwh}', [RecordKwhController::class, 'destroy']);

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('jwt')->get('me', [AuthController::class, 'me']);
Route::middleware('jwt')->post('refresh', [AuthController::class, 'refresh']);


Route::middleware('jwt')->group(function () {
    Route::apiResource('lokasi', LokasiController::class);
    Route::apiResource('ruang', RuangController::class);
    Route::apiResource('perangkat', PerangkatController::class);
    Route::apiResource('meteran', MeteranController::class);
    Route::apiResource('record-kwh', RecordKwhController::class)->only(['index', 'store', 'show', 'destroy']);
    Route::put('profile', [AuthController::class, 'updateProfile']);
    Route::put('profile/password', [AuthController::class, 'updatePassword']);
});

Route::middleware(['jwt', 'admin'])->group(function () {
    Route::get('users', [UserController::class, 'index']);
    Route::post('users', [UserController::class, 'store']);
    Route::patch('users/{user}', [UserController::class, 'update']);
    Route::delete('users/{user}', [UserController::class, 'destroy']);
});