<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FocusSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('forest-focus');
});

Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
Route::get('/sessions', [FocusSessionController::class, 'index']);
Route::post('/sessions', [FocusSessionController::class, 'store']);
