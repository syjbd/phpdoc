# 快速开始指南

## 3 分钟快速上手

### 步骤 1: 安装插件

```bash
composer require dasher/webman-docs
```

**安装完成后重启 Webman 即可，无需其他配置！**

### 步骤 2: 在控制器中添加注解

```php
<?php

namespace app\controller;

use support\Request;
use Webman\ApiDocs\Annotation as Api;

#[Api\Group(name: '示例API', description: '快速示例')]
class ExampleController
{
    #[Api\Endpoint(
        path: '/api/hello',
        method: 'GET',
        summary: 'Hello World'
    )]
    #[Api\Response(status: 200, description: '成功', schema: [
        'message' => 'Hello, World!'
    ])]
    public function hello(Request $request)
    {
        return json(['message' => 'Hello, World!']);
    }

    #[Api\Endpoint(
        path: '/api/users',
        method: 'POST',
        summary: '创建用户'
    )]
    #[Api\BodyParam(name: 'name', type: 'string', required: true, example: '张三', description: '用户名')]
    #[Api\BodyParam(name: 'email', type: 'string', required: true, example: 'zhangsan@example.com', description: '邮箱')]
    #[Api\Response(status: 201, description: '创建成功')]
    public function createUser(Request $request)
    {
        return json(['message' => 'User created'], 201);
    }
}
```

### 步骤 3: 访问文档

打开浏览器访问：`http://localhost:8787/api-docs`

完成！🎉

---

## Webman 插件特性

Webman API Docs 是一个标准的 Webman 插件，遵循官方插件规范：

1. **自动安装**：通过 `Install.php` 自动复制配置和文件
2. **自动路由**：插件路由自动注册，无需手动配置
3. **零配置启动**：安装即可用，所有配置都有默认值
4. **热插拔设计**：可随时启用/禁用

---

## 更多示例

查看 `examples/` 目录获取完整的控制器示例：
- `UserController.php` - 用户管理完整示例
- `ProductController.php` - 商品管理完整示例

---

## 常用注解速查

### 定义分组
```php
#[Api\Group(name: '分组名称', description: '分组描述')]
```

### 定义端点
```php
#[Api\Endpoint(
    path: '/api/path',
    method: 'GET',
    summary: '接口简述',
    description: '详细描述'
)]
```

### 查询参数
```php
#[Api\QueryParam(name: 'page', type: 'integer', example: 1, description: '页码')]
```

### 请求体参数
```php
#[Api\BodyParam(name: 'name', type: 'string', required: true, example: '张三')]
```

### 响应定义
```php
#[Api\Response(status: 200, description: '成功', schema: ['key' => 'value'])]
```

### 认证配置
```php
#[Api\Auth(type: 'bearer')]
```

---

## 配置选项

创建配置文件 `config/plugin/dasher/webman-docs/app.php`:

```php
<?php

return [
    'enable' => true,
    'title' => 'API 文档',
    'version' => '1.0.0',
    'controllers' => [
        base_path() . '/app/controller',
    ],
    'route' => [
        'prefix' => '/api-docs',
    ],
];
```

---

## 命令行工具

```bash
# 生成 JSON 文档
php vendor/bin/generate-docs.php --output docs.json

# 生成 YAML 文档
php vendor/bin/generate-docs.php --output docs.yaml --format yaml

# 查看帮助
php vendor/bin/generate-docs.php --help
```

---

## 下一步

- 📖 阅读 [完整文档](INSTALL.md)
- 🔍 查看 [示例代码](examples/)
- 🎨 自定义 UI 样式
- 🔐 启用认证保护
- 📤 导出 OpenAPI 文档

---

## 需要帮助？

- 查看 [常见问题](INSTALL.md#常见问题)
- 阅读 [API 参考](INSTALL.md#api-参考)
- 查看示例控制器
