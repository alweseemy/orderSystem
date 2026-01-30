<?php

declare(strict_types=1);


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\User\Profile\DeleteAccountController;
use App\Http\Controllers\API\V1\User\Profile\LogoutController;
use App\Http\Controllers\API\V1\User\Profile\MeController;
use App\Http\Controllers\API\V1\User\Order\OrderController;
use App\Http\Controllers\API\V1\WebHook\WebhookController;
use App\Http\Controllers\API\V1\User\Payment\PaymentController;
use App\Http\Controllers\API\V1\User\Auth\LoginController;
use App\Http\Controllers\API\V1\User\Auth\RegisterController;

Route::name('api.')->prefix('v1')->group(function () {


    //auth routes
    Route::prefix('auth')->middleware('throttle:10,1')->group(function () {

        Route::post('login', LoginController::class);

        Route::post('register', RegisterController::class);

    });
    Route::middleware('auth:api')->group(function () {

        // Profile routes
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('me', MeController::class)->name('me');
            Route::post('logout', LogoutController::class)->name('logout');
            Route::delete('delete-account', DeleteAccountController::class)->name('delete');
        });

        // Order  routes
        Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel']);
        Route::post('/orders/{order}/pay', [PaymentController::class, 'pay']);
        Route::apiResource('orders', OrderController::class);

        // payments routes
        Route::apiResource('payments', PaymentController::class)->only(['show','index']);

    });

    Route::post('/webhooks/{gateway}', [WebhookController::class, 'handle']);
});
