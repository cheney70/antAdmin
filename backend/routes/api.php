<?php

use Illuminate\Support\Facades\Route;
use Admin\Http\Controllers\AuthController;
use Admin\Http\Controllers\UserController;
use Admin\Http\Controllers\RoleController;
use Admin\Http\Controllers\PermissionController;
use Admin\Http\Controllers\MenuController;
use Admin\Http\Controllers\OperationLogController;

Route::middleware('cors')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout'])->middleware('jwt');
        Route::post('refresh', [AuthController::class, 'refresh'])->middleware('jwt');
        Route::get('me', [AuthController::class, 'me'])->middleware('jwt');
    });

    Route::middleware('jwt')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::post('users/{id}/roles', [UserController::class, 'assignRoles']);
        Route::post('users/{id}/reset-password', [UserController::class, 'resetPassword']);

        Route::apiResource('roles', RoleController::class);
        Route::post('roles/{id}/permissions', [RoleController::class, 'assignPermissions']);

        Route::apiResource('permissions', PermissionController::class);

        Route::apiResource('menus', MenuController::class);
        Route::get('user-menus', [MenuController::class, 'userMenus']);

        Route::apiResource('operation-logs', OperationLogController::class)->only(['index', 'show', 'destroy']);
        Route::post('operation-logs/clear', [OperationLogController::class, 'clear']);
        Route::get('operation-logs/statistics', [OperationLogController::class, 'statistics']);
    });
});