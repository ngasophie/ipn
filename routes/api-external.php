<?php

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
| Các api trong route này sẽ có prefix là /external, cấp cho các service nội bộ GHTK.
| Xác thực bằng token iam backend-backend
|
*/

Route::middleware(['enable_query_log', 'throttle:external-api'])->group(function () {
});
