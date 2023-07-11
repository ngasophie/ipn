<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware(['enable_query_log', 'auth.iam'])->group(function () {
    Route::get('/user_info', function () {
        $user = auth()->user();

        return response_success($user->toArray());
    });

    Route::group(['prefix' => 'cache-manager', 'controller' => \App\Http\Controllers\Api\CacheManagerController::class], function () {
        Route::get('/flush-all', 'flushAllCache');
        Route::get('/flush-tags', 'flushCacheTags');
        Route::get('/flush-key', 'flushCacheKey');
    });
});

// Public APIs (none-authentication)
Route::get('/ping', function () {
    return 'pong';
});


