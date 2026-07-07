<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Student\ReportController as StudentReportController;
use App\Http\Controllers\Api\Admin\ReportController as AdminReportController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::middleware('student')->prefix('student')->group(function () {
        Route::get('/reports', [StudentReportController::class, 'index']);
        Route::post('/reports', [StudentReportController::class, 'store']);
        Route::get('/reports/{report}', [StudentReportController::class, 'show']);
    });

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/reports', [AdminReportController::class, 'index']);
        Route::get('/reports/{report}', [AdminReportController::class, 'show']);
        Route::put('/reports/{report}', [AdminReportController::class, 'update']);
    });
});
