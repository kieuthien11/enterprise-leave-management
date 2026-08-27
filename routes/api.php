<?php

use App\Http\Controllers\LeaveController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['check.session'])->group(function () {
    Route::get('/leaves', [LeaveController::class, 'index']);
    Route::post('/leaves', [LeaveController::class, 'store']);
    Route::delete('/leaves/{id}', [LeaveController::class, 'destroy']);
});


