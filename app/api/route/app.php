<?php
use think\facade\Route;

// API 路由组，统一前缀 /api
Route::group('api', function() {
    // 认证相关路由（无需token）
    Route::post('auth/login', 'api.auth/login');
    Route::post('auth/logout', 'api.auth/logout');
    
    // 需要token认证的路由组
    Route::group('', function() {
        Route::get('user/info', 'api.user/info');
        Route::get('user/profile', 'api.user/profile');
    })->middleware(\app\api\middleware\Auth::class);
});
