<?php
namespace app\api\controller;

use app\api\validate\LoginValidate;
use app\api\service\AuthService;
use think\exception\ValidateException;
use think\facade\Request;

class AuthController extends BaseController
{
    /**
     * POST /api/auth/login
     */
    public function login()
    {
        // 获取POST数据（ThinkPHP自动解析JSON）
        $params = Request::post();
        
        // 验证参数
        try {
            (new LoginValidate())->check($params);
        } catch (ValidateException $e) {
            return json(['msg' => $e->getError(), 'code' => 400]);
        }

        // 执行登录
        $result = AuthService::login($params);
        
        if (!$result['success']) {
            return json(['msg' => $result['msg'], 'code' => 401]);
        }

        // 构造返回数据
        $data = [
            'token' => $result['token'],
            'expire_in' => 7200, // 2小时，实际可配置
            'user' => $result['user'],
            'game' => [
                'server_time' => time(),
                'server_list' => [
                    ['id'=>1,'name'=>'一区-晨光','status'=>'online'],
                    ['id'=>2,'name'=>'二区-星辰','status'=>'maintain'],
                ],
                'notice' => '欢迎登录测试游戏API',
            ]
        ];

        return json(['msg' => '登录成功', 'code' => 200, 'data' => $data]);
    }
    
    /**
     * POST /api/auth/logout
     */
    public function logout()
    {
        $token = $this->getAccessToken();
        
        if (!$token) {
            return $this->json('token不能为空', 400);
        }
        
        $result = AuthService::logout($token);
        
        if ($result['success']) {
            return $this->json($result['msg'], 200);
        }
        
        return $this->json($result['msg'], 400);
    }
}
