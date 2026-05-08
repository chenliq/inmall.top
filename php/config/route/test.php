<?php

use Webman\Route;
use \app\admin\controller\TestController as AdminTestController;

Route::get('/test', [AdminTestController::class, 'test']);
