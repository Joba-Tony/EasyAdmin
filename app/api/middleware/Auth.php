<?php
declare(strict_types=1);

namespace app\api\middleware;

use app\api\service\AuthService;
use think\Response;

/**
 * API Token 验证中间件
 */
class Auth
{
    public function handle($request, \Closure $next)
    {
        // 获取token
        $token = $request->header('Authorization');
        if ($token && str_starts_with($token, 'Bearer ')) {
            $token = substr($token, 7);
        }
        
        // 验证token
        $result = AuthService::verifyToken($token);
        
        if (!$result['success']) {
            return Response::create([
                'msg' => $result['msg'],
                'code' => 401,
                'time' => time()
            ], 'json', 401);
        }
        
        // 将用户信息添加到请求中
        $request->user = $result['user'];
        
        return $next($request);
    }
}