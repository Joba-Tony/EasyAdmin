<?php
namespace app\api\controller;

use think\facade\Request;

class UserController extends BaseController
{
    /**
     * GET /api/user/info
     * 获取用户信息（需要token认证）
     */
    public function info()
    {
        // 从中间件中获取用户信息
        $user = Request::instance()->user ?? null;
        
        if (!$user) {
            return $this->json('用户信息获取失败', 500);
        }
        
        // 模拟更多用户数据
        $data = [
            'user' => $user,
            'game_data' => [
                'level' => 15,
                'exp' => 8520,
                'gold' => 99999,
                'vip_level' => 3,
                'last_login' => date('Y-m-d H:i:s'),
            ],
            'inventory' => [
                ['item_id' => 1001, 'name' => '新手剑', 'count' => 1],
                ['item_id' => 2001, 'name' => '生命药水', 'count' => 50],
                ['item_id' => 3001, 'name' => '金币', 'count' => 99999],
            ]
        ];
        
        return $this->json('获取成功', 200, $data);
    }
    
    /**
     * GET /api/user/profile
     * 获取用户档案（需要token认证）
     */
    public function profile()
    {
        $user = Request::instance()->user ?? null;
        
        if (!$user) {
            return $this->json('用户信息获取失败', 500);
        }
        
        $data = [
            'profile' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'nickname' => $user['nickname'],
                'avatar' => 'https://example.com/avatar/' . $user['id'] . '.png',
                'register_time' => '2024-01-01',
                'total_play_time' => '128小时30分钟',
                'achievements' => [
                    '新手上路', '勇敢者', '探索家', '收集家'
                ]
            ],
            'statistics' => [
                'battles_won' => 156,
                'battles_lost' => 43,
                'highest_score' => 98520,
                'friends_count' => 23,
            ]
        ];
        
        return $this->json('获取成功', 200, $data);
    }
}