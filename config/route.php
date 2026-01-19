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

Route::get('/phpinfo', [app\controller\IndexController::class, 'phpinfo']);

Route::get('/time', function () {
    return date('Y-m-d H:i:s', time());
});

//测试
Route::group('/test', function () {
    Route::get('/concurrency1', [app\controller\IndexController::class, 'concurrency1']);
    Route::get('/concurrency2', [app\controller\IndexController::class, 'concurrency2']);
});






// Route::disableDefaultRoute();