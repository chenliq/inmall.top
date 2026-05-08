<?php

use Webman\Route;
use app\admin\controller\MerchantController;
use app\admin\controller\BrandController;
use app\admin\controller\GoodsCategoryController;
use app\admin\controller\GoodsController;

Route::group('/merchants', function () {
    Route::get('', [MerchantController::class, 'index']);
    Route::get('/{id:\d+}', [MerchantController::class, 'get'])->name('merchantDetail');
    Route::post('', [MerchantController::class, 'create']);
    Route::put('/{id:\d+}', [MerchantController::class, 'update']);
    Route::delete('[/{id:\d+}]', [MerchantController::class, 'delete']);
    Route::delete('/', [MerchantController::class, 'delete']);
});

Route::group('/brands', function () {
    Route::get('', [BrandController::class, 'index']);
    Route::get('/{id:\d+}', [BrandController::class, 'get'])->name('brandDetail');
    Route::post('', [BrandController::class, 'create']);
    Route::put('/{id:\d+}', [BrandController::class, 'update']);
    Route::delete('[/{id:\d+}]', [BrandController::class, 'delete']);
    Route::delete('/', [BrandController::class, 'delete']);
});

Route::group('/goods/categories', function () {
    Route::get('', [GoodsCategoryController::class, 'index']);
    Route::get('/{id:\d+}', [GoodsCategoryController::class, 'get'])->name('goodsCategoryDetail');
    Route::post('', [GoodsCategoryController::class, 'create']);
    Route::put('/{id:\d+}', [GoodsCategoryController::class, 'update']);
    Route::delete('[/{id:\d+}]', [GoodsCategoryController::class, 'delete']);
    Route::delete('/', [GoodsCategoryController::class, 'delete']);
});

Route::group('/goods', function () {
    Route::get('', [GoodsController::class, 'index']);
    Route::get('/{id:\d+}', [GoodsController::class, 'get'])->name('goodsDetail');
    Route::post('', [GoodsController::class, 'create']);
    Route::put('/{id:\d+}', [GoodsController::class, 'update']);
    Route::delete('[/{id:\d+}]', [GoodsController::class, 'delete']);
    Route::delete('/', [GoodsController::class, 'delete']);
});