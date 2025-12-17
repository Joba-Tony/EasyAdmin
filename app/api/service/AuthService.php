<?php
declare(strict_types=1);

namespace app\api\service;

use think\facade\Db;
use think\exception\ValidateException;

/**
 * API 用户认证服务
 */
class AuthService
{
    /**
     * 用户登录
     */
    public static function login(array $data): array
    {
        // 验证用户名密码（这里使用admin表作为示例，实际项目应该有独立的游戏用户表）
        $user = Db::name('admin_admin')
            ->where([
                'username' => trim($data['username']),
                'password' => set_password(trim($data['password'])),
                'status' => 1
            ])
            ->find();
            
        if (!$user) {
            return ['success' => false, 'msg' => '用户名或密码错误'];
        }
        
        // 生成token
        $token = self::generateToken($user['id']);
        
        // 更新用户token
        Db::name('admin_admin')
            ->where('id', $user['id'])
            ->update(['token' => $token]);
            
        return [
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'nickname' => $user['nickname'] ?: '测试玩家',
            ]
        ];
    }
    
    /**
     * 验证token
     */
    public static function verifyToken(string $token): array
    {
        if (empty($token)) {
            return ['success' => false, 'msg' => 'token不能为空'];
        }
        
        $user = Db::name('admin_admin')
            ->where(['token' => $token, 'status' => 1])
            ->find();
            
        if (!$user) {
            return ['success' => false, 'msg' => 'token无效或已过期'];
        }
        
        return [
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'nickname' => $user['nickname'] ?: '测试玩家',
            ]
        ];
    }
    
    /**
     * 生成token
     */
    private static function generateToken(int $userId): string
    {
        return rand_string('32') . $userId . microtime(true);
    }
    
    /**
     * 退出登录
     */
    public static function logout(string $token): array
    {
        if (empty($token)) {
            return ['success' => false, 'msg' => 'token不能为空'];
        }
        
        $result = Db::name('admin_admin')
            ->where('token', $token)
            ->update(['token' => null]);
            
        if ($result) {
            return ['success' => true, 'msg' => '退出成功'];
        }
        
        return ['success' => false, 'msg' => '退出失败'];
    }
}