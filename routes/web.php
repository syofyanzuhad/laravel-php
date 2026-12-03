<?php

use App\Http\Controllers\MetricsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/metrics', [MetricsController::class, 'metrics']);
Route::get('/benchmark', [MetricsController::class, 'benchmarkPage']);
Route::get('/api/metrics', [MetricsController::class, 'metrics']);
Route::get('/api/benchmark', [MetricsController::class, 'benchmarkApi']);
