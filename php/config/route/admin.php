<?php

use app\admin\controller\IndexController;
use app\admin\controller\AccountController;
use app\admin\controller\MenuController;
use app\admin\controller\RoleController;
use app\admin\controller\PermissionController;
use Webman\Route;

Route::get('/', [IndexController::class, 'index'])->name('index');
Route::post('/login', [IndexController::class, 'login'])->name('login');
Route::post('/logout', [IndexController::class, 'logout'])->name('logout');
Route::get('/mine', [IndexController::class, 'mine'])->name('mine');
Route::get('/menus', [MenuController::class, 'index'])->name('menus');
Route::get('/qrcode', [IndexController::class, 'qrcode'])->name('qrcode');
Route::get('/home', [IndexController::class, 'home'])->name('home');

Route::group('/accounts', function () {
    Route::get('', [AccountController::class, 'index']);
    Route::get('/{id:\d+}', [AccountController::class, 'get'])->name('accountDetail');
    Route::post('', [AccountController::class, 'create']);
    Route::put('/{id:\d+}', [AccountController::class, 'update']);
    Route::delete('[/{id:\d+}]', [AccountController::class, 'delete']);
    Route::delete('/', [AccountController::class, 'delete']);
    Route::post('/myPassword', [AccountController::class, 'changePassword'])->setParams(['isMine' => true]);
    Route::post('/password', [AccountController::class, 'changePassword']);
    Route::get('/{id}/roles', [AccountController::class, 'roles']);
    Route::put('/{id}/roles', [AccountController::class, 'allotRoles']);
});

Route::group('/roles', function () {
    Route::get('', [RoleController::class, 'index']);
    Route::get('/{id:\d+}', [RoleController::class, 'get']);
    Route::post('', [RoleController::class, 'create']);
    Route::put('/{id:\d+}', [RoleController::class, 'update']);
    Route::delete('[/{id:\d+}]', [RoleController::class, 'delete']);
    Route::delete('/', [RoleController::class, 'delete']);
    Route::get('/{id}/permissions', [RoleController::class, 'permissions']);
    Route::put('/{id}/permissions', [RoleController::class, 'allotPermissions']);
});

Route::group('/permissions', function () {
    Route::get('', [PermissionController::class, 'index']);
    Route::get('/{id:\d+}', [PermissionController::class, 'get']);
    Route::put('/{id:\d+}', [PermissionController::class, 'updateIcon']);
});

includeRoutes(__DIR__ . '/admin');



