<?php

use App\Http\Controllers\ApiController;
use App\Http\Middleware\ReCaptchaMiddleware;


Route::post('/send-message', [ApiController::class, 'sendMessage'])
    ->middleware(ReCaptchaMiddleware::class)
    ->name('api.send-message');
