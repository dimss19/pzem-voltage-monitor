<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rute API untuk integrasi dengan hardware IoT (ESP32) dan pembacaan data.
|
*/

// GET /api/get-status - Dipanggil oleh colokan.ino untuk instruksi relay
Route::get('/get-status', [ApiController::class, 'getStatus']);

// CRUD Data Sensor
Route::get('/sensor-data', [ApiController::class, 'index']);
Route::post('/sensor-data', [ApiController::class, 'store']);
Route::delete('/sensor-data/{id?}', [ApiController::class, 'destroy']);
