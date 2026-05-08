<?php
/**
 * This file is part of webman.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    walkor<walkor@workerman.net>
 * @copyright walkor<walkor@workerman.net>
 * @link      http://www.workerman.net/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

use Webman\Route;
use app\controller\IndexController;

Route::disableDefaultRoute();

Route::fallback(function () {
    return json(['code' => 404, 'msg' => '404 not found']);
});

Route::get('/', [IndexController::class, 'index']);

Route::group('/admin', function () {
    require_once config_path('route/admin.php');
});

Route::group('/api', function () {
    require_once config_path('route/api.php');
});

function includeRoutes($dir): void
{
    foreach (glob($dir . '/*.php') as $file) {
        include_once $file;
    }
}
