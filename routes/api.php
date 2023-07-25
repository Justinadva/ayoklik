<?php

use App\Http\Controllers\Api\GenerateTokenController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\RecordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::prefix('token')
    ->group(function () {
        Route::get('generate', [GenerateTokenController::class, 'getGenerate']);
        Route::get('update', [GenerateTokenController::class, 'getUpdate']);
    });

/**
 * Route with token
 */
Route::middleware([
    \App\Http\Middleware\Api\NonAuthenticationMiddleware::class,
])->group(function () {
    // your route here
    Route::prefix('auth')
        ->group(function () {
            Route::post('login', [LoginController::class, 'postIndex']);
            Route::get('logout', [LoginController::class, 'getLogout']);
        });
    /**
     * Route with authentication users
     */
    Route::middleware([
        \App\Http\Middleware\Api\AuthenticationMiddleware::class,
    ])->group(function () {
        Route::prefix('master')
            ->group(function () {
                Route::get('dosen-course', [MasterDataController::class, 'getDosenCourse']);
                Route::get('class', [MasterDataController::class, 'getClass']);
            });

        Route::post('record', [RecordController::class, 'postIndex']);

    });
});
