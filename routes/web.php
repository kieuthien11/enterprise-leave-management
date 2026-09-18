<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;

Route::middleware(['web'])->group(function () {
    Route::get('/', function () {
        return view('index');
    });

    Route::get('/login', function () {
        return view('auth.login');
    });
    
    Route::get('/leave', function () {
        return view('leave.index');
    });

    Route::get('/leave/approval', function () {
        return view('leave.approval');
    });
    
    Route::get('/user', function () {
        return view('user.index');
    });
    
    Route::get('/follow-user', function () {
        return view('follow-user.index');
    });

    Route::get('/department', function () {
        return view('department.index');
    });

     Route::get('/leave-type', function () {
        return view('leave-type.index');
    });

    Route::get('/position', function () {
        return view('position.index');
    });

    Route::get('/workflow', function () {
        return view('workflow.index');
    });

    Route::get('/workflow/{id}/detail', function () {
        return view('workflow-detail.index');
    });

    Route::get('/audit-log', function () {
        return view('audit-log.index');
    });
});


Route::get('/auth/google', [
    GoogleAuthController::class,
    'redirect'
]);

Route::get('/auth/google/callback', [
    GoogleAuthController::class,
    'callback'
]);

Route::get('/auth/google/success', function () {
    return view('auth.google-success');
});