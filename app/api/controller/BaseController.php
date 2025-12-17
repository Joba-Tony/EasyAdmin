<?php
declare(strict_types=1);

namespace app\api\controller;

use app\BaseController as CoreBaseController;
use think\facade\Request;

/**
 * API 模块基础控制器
 * 可在此做：
 *  - 统一的鉴权（如 token 验证）
 *  - 统一的跨域 / Header 设置
 *  - 统一的 JSON 响应封装（沿用 traits\Base 中 json 即可）
 */
abstract class BaseController extends CoreBaseController
{
    protected function initialize()
    {
        parent::initialize();
        // 可以在此添加跨域或鉴权的预处理（当前留空）
    }

    /**
     * 获取当前请求携带的 token (示例)
     */
    protected function getAccessToken(): ?string
    {
        $token = Request::header('Authorization');
        if ($token && str_starts_with($token, 'Bearer ')) {
            $token = substr($token, 7);
        }
        return $token ?: null;
    }
}
