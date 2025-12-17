<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;

Route::get('think', function () {
    return 'hello,ThinkPHP6!';
});

Route::get('hello/:name', 'index/hello');

// 简单的API测试路由
Route::get('api/test', function() {
    return json(['msg' => 'API test success', 'time' => date('Y-m-d H:i:s')]);
});

// 测试控制器路由
Route::get('api/controller-test', '\app\api\controller\UserController@info');

// API路由组，统一前缀 /api
Route::group('api', function() {
    // 认证相关路由（无需token）
    Route::post('auth/login', '\app\api\controller\AuthController@login');
    Route::post('auth/logout', '\app\api\controller\AuthController@logout');
    
    // 需要token认证的路由组
    Route::group('', function() {
        Route::get('user/info', '\app\api\controller\UserController@info');
        Route::get('user/profile', '\app\api\controller\UserController@profile');
    })->middleware(\app\api\middleware\Auth::class);
});
