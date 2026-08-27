<?php

use App\Http\Controllers\LeaveController;
use App\Http\Controllers\UserController;

Route::middleware(['web'])->group(function () {
    Route::get('/leave', function () {
        return view('leave.index');
    });

    Route::get('/leave/approval', function () {
        return view('leave.approval');
    });
    
    Route::get('/user', function () {
        return view('user.index');
    });
    
});
