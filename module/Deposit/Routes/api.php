<?php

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

Route::middleware('auth:api')->group(function () {
    // Add the authentication-required APIs here
});

// Public APIs (none-authentication)
Route::get('/ping', function () {
    return 'pong';
});

Route::group([
    'middleware' => 'auth.iam',
    'prefix'     => 'deposit-config',
    'controller' => \Module\Deposit\Http\Controllers\DepositConfigController::class,
], function () {
    Route::post('/migrate-data', 'migrateData');
    Route::get('/get-config', 'getConfig');
    Route::post('/update-config', 'updateConfig');
    Route::delete('/delete-config', 'deleteConfig');
    Route::get('/export-config', 'exportConfig');
    Route::post('/create-config', 'createConfig');
});

Route::group([
    'prefix'     => 'deposit',
    'controller' => \Module\Deposit\Http\Controllers\DepositController::class,
], function () {
    Route::post('/payment-via-qr', 'paymentViaQR')->middleware('auth.iam_client:api_post_deposit');
    Route::get('/generate-qr', 'generateQr')->middleware('auth.iam');
//    Route::post('/update-deposit-by-rule', 'updateDepositByRule')->middleware('auth.iam_client:api_post_deposit');
        Route::post('/update-deposit-by-rule', 'updateDepositByRule');

});
