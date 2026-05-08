<?php

use Webman\Route;
use app\api\controller\AccountController;

Route::group('/account', function () {
    Route::get('', [AccountController::class, 'index']);
    //Route::get('/{id:\d+}', [AccountController::class, 'get']);
    //Route::post('', [AccountController::class, 'create']);
    //Route::put('/{id:\d+}', [AccountController::class, 'update']);
    //Route::delete('[/{id:\d+}]', [AccountController::class, 'delete']);
    //Route::delete('/', [AccountController::class, 'delete']);
});