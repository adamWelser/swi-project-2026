<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\ProtectedImageController;
use App\Http\Controllers\Api\RootController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All endpoints expected by the Vue frontend. Authentication is provided by
| Laravel Sanctum (bearer personal access tokens).
| Role-based authorization is provided via the `role:` alias middleware.
|
*/

Route::get('/root', [RootController::class, 'index']);

Route::prefix('api/v1')->group(function () {

    // ---- Auth ----------------------------------------------------------
    Route::prefix('auth')->group(function () {
        Route::post('/authenticate', [AuthController::class, 'authenticate'])
            ->middleware('throttle:5,1'); // 5 attempts/minute per IP+email
        Route::post('/register',     [AuthController::class, 'register'])
            ->middleware('throttle:10,60'); // 10 registrations/hour per IP

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);

            Route::middleware('role:ADMIN')
                ->post('/admin/{userId}/approve', [AuthController::class, 'approve'])
                ->whereNumber('userId');
        });
    });

    // ---- Items ---------------------------------------------------------
    Route::prefix('items')->middleware('auth:sanctum')->group(function () {
        Route::get('/',     [ItemController::class, 'index']);
        Route::get('/{id}', [ItemController::class, 'show'])->whereNumber('id');

        Route::middleware('role:ADMIN')->group(function () {
            Route::post('/admin',                 [ItemController::class, 'store']);
            Route::match(['put', 'post'], '/admin/{id}', [ItemController::class, 'update'])->whereNumber('id');
            Route::delete('/admin/{id}',          [ItemController::class, 'destroy'])->whereNumber('id');
        });
    });

    // ---- Users ---------------------------------------------------------
    Route::prefix('user')->middleware('auth:sanctum')->group(function () {
        Route::get('/me', [UserController::class, 'me']);

        Route::middleware('role:ADMIN')->prefix('admin')->group(function () {
            Route::get('/',               [UserController::class, 'index']);
            Route::get('/pending-users',  [UserController::class, 'pending']);
            Route::post('/',              [UserController::class, 'store']);
            Route::get('/{id}',           [UserController::class, 'show'])->whereNumber('id');
            Route::put('/{id}',           [UserController::class, 'update'])->whereNumber('id');
            Route::delete('/{id}',        [UserController::class, 'destroy'])->whereNumber('id');
        });
    });
});

// ---- Protected image streaming -----------------------------------------
Route::middleware('auth:sanctum')
    ->get('/secure-image/{filename}', [ProtectedImageController::class, 'show'])
    ->where('filename', '[A-Za-z0-9._-]+');
