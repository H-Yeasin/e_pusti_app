<?php

use App\Http\Controllers\BdappsController;
use Illuminate\Support\Facades\Route;

Route::post('otp/request', [BdappsController::class, 'requestOtp'])->middleware('throttle:3,10');
Route::post('otp/verify', [BdappsController::class, 'verifyOtp'])->middleware('throttle:10,10');
Route::post('bdapps/notify/{secret}', [BdappsController::class, 'notify']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('subscription/status', [BdappsController::class, 'status']);
    Route::post('subscription/unsubscribe', [BdappsController::class, 'unsubscribe']);
});
