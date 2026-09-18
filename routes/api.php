<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\WorkflowDetailController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuditLogController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['check.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);

    Route::get('/me', [AuthController::class, 'me']);
    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/leaves', [LeaveController::class, 'index']);
    Route::post('/leaves', [LeaveController::class, 'store']);
    Route::delete('/leaves/{id}', [LeaveController::class, 'destroy']);

    Route::post('/chat', [ChatController::class, 'chat']);
    Route::get('/chat/history', [ChatController::class, 'history']);

    Route::get('/audit-log', [AuditLogController::class, 'index']);

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::get('/leave-types', [LeaveTypeController::class, 'index']);
    Route::get('/positions', [PositionController::class, 'index']);
    Route::get('/workflows', [WorkflowController::class, 'index']);
    Route::get('/workflows/{workflowId}/details', [WorkflowDetailController::class, 'index']);

    Route::middleware(['role:admin'])->group(function () {
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);

        Route::post('/departments', [DepartmentController::class, 'store']);
        Route::put('/departments/{id}', [DepartmentController::class, 'update']);
        Route::delete('/departments/{id}', [DepartmentController::class, 'destroy']);

        Route::post('/leave-types', [LeaveTypeController::class, 'store']);
        Route::put('/leave-types/{id}', [LeaveTypeController::class, 'update']);
        Route::delete('/leave-types/{id}', [LeaveTypeController::class, 'destroy']);

        Route::post('/positions', [PositionController::class, 'store']);
        Route::put('/positions/{id}', [PositionController::class, 'update']);
        Route::delete('/positions/{id}', [PositionController::class, 'destroy']);

        Route::post('/workflows', [WorkflowController::class, 'store']);
        Route::get('/workflows/{id}', [WorkflowController::class, 'detail']);
        Route::put('/workflows/{id}', [WorkflowController::class, 'update']);
        Route::delete('/workflows/{id}', [WorkflowController::class, 'destroy']);

        Route::post('/workflows/{workflowId}/details', [WorkflowDetailController::class, 'store']);
        Route::put('/workflows/{workflowId}/details/{id}', [WorkflowDetailController::class, 'update']);
        Route::delete('/workflows/{workflowId}/details/{id}', [WorkflowDetailController::class, 'destroy']);

    });

    Route::middleware(['role:manager'])->group(function () {

        Route::get('/leaves/approval', [
            LeaveController::class,
            'getApprovalList'
        ]);

        Route::put('/leaves/{id}/status', [
            LeaveController::class,
            'updateStatus'
        ]);

        Route::get('/follow-users', [
            UserController::class,
            'getFollowUsers'
        ]);
    });
});


