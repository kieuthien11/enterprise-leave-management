<?php

use App\Http\Controllers\LeaveController;

Route::middleware(['web'])->group(function () {
    Route::get('/leave', function () {
        return view('leave.index');
    });

    Route::get('/leave/approval', function () {
        return view('leave.approval');
    });
    
});
