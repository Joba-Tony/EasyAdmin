
<div align="center">
<br/>
<br/>
<img src="/public/static/admin/images/logo.png" width="90px" style="margin-top:30px;"/>
   <h1 align="center">
    Pear Admin Think
   </h1>
    <h4 align="center">
    开 箱 即 用 的 PHP 快 速 开 发 平 台
  </h4> 

  [预 览](http://pear.jianla.cn)   |   [官 网](http://www.pearadmin.com/)   |   [群聊](https://jq.qq.com/?_wv=1027&k=TkLAKUxC)   |   [社区](http://forum.pearadmin.com/)

</div>

<p align="center">
    <a href="#">
        <img src="https://img.shields.io/badge/Pear Admin Layui-3.6.5+-green.svg" alt="Pear Admin Layui Version">
    </a>
	<a href="#">
        <img src="https://img.shields.io/badge/php-7.3.0+-green.svg" alt="PHP Version">
    </a>
    <a href="#">
        <img src="https://img.shields.io/badge/mysql-5.7.0+-green.svg" alt="MYSQL Version">
    </a>
</p>

<div align="center">
  <img  width="92%" style="border-radius:10px;margin-top:20px;margin-bottom:20px;box-shadow: 2px 0 6px gray;" src="https://images.gitee.com/uploads/images/2020/1019/104805_042b888c_4835367.png" />
</div>

#### 项目简介
>Pear Admin Think 基于 ThinkPHP 6 的快速开发平台，通过简单的代码生成功能，即可快速构建你的功能业务，努力成为最顺手的轮子。

#### 项目结构
```
Pear-Admin-Think/
├── app/                    # 应用目录
│   ├── admin/             # 后台模块
│   │   ├── controller/    # 控制器
│   │   └── event.php      # 事件定义
│   ├── common/            # 公共模块
│   │   ├── model/         # 数据模型
│   │   ├── service/       # 业务逻辑
│   │   ├── middleware/    # 中间件
│   │   ├── validate/      # 验证器
│   │   └── util/          # 工具类
│   ├── index/             # 前台模块
│   └── install/           # 安装模块
├── config/                # 配置文件
├── public/                # 入口文件和资源文件
│   ├── static/            # 静态资源
│   │   ├── admin/         # 后台静态资源
│   │   └── component/     # 组件资源
│   ├── admin.php          # 后台入口
│   ├── index.php          # 前台入口
│   └── install.php        # 安装入口
├── view/                  # 视图模板
│   ├── admin/             # 后台模板
│   ├── index/             # 前台模板
│   └── install/           # 安装模板
├── extend/                # 扩展类库
└── vendor/                # Composer 依赖包
```

#### 功能介绍

**核心功能**
* 🔐 **用户管理** - 管理员账户管理，支持角色分配
* 🛡️ **权限控制** - 基于RBAC的角色权限管理
* ⚡ **一键CRUD** - 快速生成增删改查功能
* 📋 **菜单管理** - 动态菜单配置，支持无限级分类
* 📊 **系统监控** - 操作日志记录，系统状态监控

**业务功能**
* 📁 **文件管理** - 图库管理，支持多种存储方式
* ⚙️ **系统设置** - 灵活的系统参数配置
* 📧 **邮件发送** - 集成邮件发送功能
* 🎨 **海报生成** - 动态海报生成工具
* 📊 **Excel导出** - 数据导出功能

**扩展功能**
* 🔄 **任务队列** - 异步任务处理
* ☁️ **OSS存储** - 支持阿里云、七牛云等


#### 环境要求
* PHP >= 7.3.0
* MySQL >= 5.7.0
* Apache/Nginx
* Composer
* PHP 扩展：gd、mbstring、pdo_mysql、curl、fileinfo

#### 本地使用步骤

**1. 克隆项目**
```bash
git clone https://gitee.com/pear-admin/Pear-Admin-Think
cd Pear-Admin-Think
```

**2. 安装依赖**
```bash
# 如果使用 phpStudy 等集成环境，请使用对应的 PHP 路径
composer install

# 或者指定 PHP 路径（以 phpStudy 为例）
D:\phpstudy_pro\Extensions\php\php7.4.3nts\php.exe composer.phar install
```

**3. 配置 Web 服务器**
* 将项目部署到 Web 服务器
* 设置网站根目录为 `public` 目录
* 配置 ThinkPHP 伪静态规则（见下方配置）

**4. 运行安装程序**
* 访问网站地址，系统会自动跳转到安装界面
* 根据提示配置数据库连接信息
* 完成安装后会生成 `public/install.lock` 文件

**5. 访问系统**
* 前台地址：`http://your-domain/`
* 后台地址：`http://your-domain/admin.php`
* 默认管理员账号请查看安装完成后的提示

#### 伪静态配置

**Apache (.htaccess)**
```apache
<IfModule mod_rewrite.c>
  Options +FollowSymlinks -Multiviews
  RewriteEngine On
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteRule ^(.*)$ index.php/$1 [QSA,PT,L]
</IfModule>
```

**Nginx**
```nginx
location / {
    if (!-e $request_filename) {
        rewrite ^(.*)$ /index.php?s=/$1 last;
    }
}
```

#### 目录权限
确保以下目录具有写入权限：
* `public/upload/` - 文件上传目录
* `runtime/` - 运行时目录
* `public/install.lock` - 安装锁文件

#### CRUD 生成器使用规则

**开启调试模式**
在 `.env` 文件中设置：
```env
APP_DEBUG = true
```

**数据表字段命名规范**
* 字段名必须采用 **下划线命名法**（如：`user_name`、`create_time`）
* 主键建议使用 `id`，自增类型
* 时间字段建议使用：
  - `create_time` - 创建时间
  - `update_time` - 更新时间  
  - `delete_time` - 软删除时间（可选）

**字段类型与表单控件对应关系**
| 字段后缀 | 表单控件 | 说明 |
|---------|---------|------|
| `_time` | datetime | 日期时间选择器 |
| `_date` | date | 日期选择器 |
| `_text` | textarea | 多行文本框 |
| `_image` | upload | 图片上传 |
| `_file` | upload | 文件上传 |
| `_status` | select | 状态选择（0/1） |
| `_type` | select | 类型选择 |
| `_content` | editor | 富文本编辑器 |

**生成步骤**
1. 创建数据表，遵循命名规范
2. 进入后台 → 系统工具 → 代码生成
3. 选择要生成的数据表
4. 配置生成选项（模块、控制器名称等）
5. 点击生成，系统自动创建 CRUD 文件

**自动生成的文件**
* `Controller` - 控制器文件
* `Model` - 模型文件  
* `Service` - 服务层文件
* `Validate` - 验证器文件
* `View` - 视图模板文件（增删改查页面）

**软删除功能**
* 定义 `delete_time` 字段，系统自动生成回收站功能
* 支持数据恢复和彻底删除
* 如不需要可手动删除相关代码

#### 高级配置

**隐藏后台入口**
在 `config/app.php` 中配置域名绑定：
```php
'domain_bind' => [
    'admin.your-domain.com' => 'admin', // 绑定 admin 模块到子域名
],
```

**队列配置**
1. 配置 `config/queue.php` 文件
2. 启动队列消费者：
```bash
php think queue:listen
```

**OSS 存储配置**
在 `config/filesystem.php` 中配置对应的云存储参数

#### 常见问题

**Q: composer install 失败，提示缺少 GD 扩展？**
A: 需要在 php.ini 中启用 GD 扩展：`extension=gd`

**Q: 如何重新安装系统？**
A: 删除 `public/install.lock` 文件，重新访问网站

**Q: 生成的 CRUD 页面样式异常？**
A: 检查静态资源路径，确保 `public/static/` 目录可访问

**Q: 队列任务不执行？**
A: 检查队列配置，确保已启动队列消费进程

#### 预览项目

|  |  |
|---------------------|---------------------|
| ![](readme/1.png)  |![](readme/2.png)  |
| ![](readme/3.png)|  ![](readme/4.png)   |
| ![](readme/5.png)|  ![](readme/6.png)  |

#### 项目声明
> 本项目仅供学习交流使用，请勿用于商业用途。使用本项目产生的任何法律责任由使用者自行承担。

#### 技术支持
* 📖 [在线文档](http://www.pearadmin.com/)
* 💬 [QQ交流群](https://jq.qq.com/?_wv=1027&k=TkLAKUxC)  
* 🌐 [社区论坛](http://forum.pearadmin.com/)
* 🎯 [问题反馈](https://gitee.com/pear-admin/Pear-Admin-Think/issues)

#### 更新日志
查看 [CHANGELOG.md](CHANGELOG.md) 了解版本更新内容

#### 贡献指南
欢迎提交 Issue 和 Pull Request 来完善项目
1. Fork 本项目
2. 创建特性分支 (`git checkout -b feature/AmazingFeature`)
3. 提交更改 (`git commit -m 'Add some AmazingFeature'`)
4. 推送到分支 (`git push origin feature/AmazingFeature`)
5. 提交 Pull Request

#### 开源协议
本项目基于 [Apache-2.0](LICENSE.txt) 协议开源

### API 模块（示例）
已新增 `app/api` 模块用于承载对外接口，当前示例：游戏登录。

目录结构：
```
app/api/
  controller/
    BaseController.php   # API 基础控制器(继承 app\BaseController)
    AuthController.php   # 登录示例
  validate/
    LoginValidate.php    # 登录参数验证
  route/
    app.php              # API 路由定义 (/api 前缀)
  service/               # 业务服务层（预留）
  middleware/            # 中间件（预留）
```

示例接口：
```
POST /api/auth/login
Content-Type: application/json
{
  "username": "testuser",
  "password": "123456"
}
```

返回（示例）：
```json
{
  "msg": "登录成功",
  "code": 200,
  "time": 1700000000,
  "data": {
    "token": "<随机token>",
    "expire_in": 7200,
    "user": {
      "id": 1001,
      "username": "testuser",
      "nickname": "测试玩家",
      "avatar": "https://example.com/avatar.png",
      "roles": ["player"]
    },
    "game": {
      "server_time": 1700000000,
      "server_list": [
        {"id":1,"name":"一区-晨光","status":"online"},
        {"id":2,"name":"二区-星辰","status":"maintain"}
      ],
      "notice": "欢迎登录测试游戏 API"
    }
  }
}
```

后续扩展建议：
1. 在 `middleware` 中新增 Token 校验中间件，路由分组统一挂载
2. 在 `service` 中抽离认证与用户业务逻辑，控制器只做输入输出
3. 引入版本号前缀：如 `Route::group('api/v1', ...)` 便于升级
4. 统一错误码约定（文档化），在 `traits/Base` 基础上封装 `ApiResponse` Trait
5. 增加限流与签名（可接入网关或中间件）

如需继续扩展，请在此段落下方补充文档。