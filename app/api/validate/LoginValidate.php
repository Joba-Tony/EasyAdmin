<?php
namespace app\api\validate;

use think\Validate;

class LoginValidate extends Validate
{
    protected $rule = [
        'username' => 'require|min:3|max:32',
        'password' => 'require|min:6|max:64',
    ];

    protected $message = [
        'username.require' => '用户名不能为空',
        'username.min' => '用户名长度至少3位',
        'username.max' => '用户名长度不能超过32位',
        'password.require' => '密码不能为空',
        'password.min' => '密码长度至少6位',
        'password.max' => '密码长度不能超过64位',
    ];
}
