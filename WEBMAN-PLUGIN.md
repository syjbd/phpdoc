# Webman API Docs - Webman 插件说明

## 插件规范

本插件严格遵循 [Webman 官方插件开发规范](https://webman.workerman.net/doc/zh-cn/plugin/create.html)。

## 安装方式

### 一键安装（推荐）

```bash
composer require dasher/webman-docs
```

安装过程中，Webman 插件系统会自动执行 `Webman\ApiDocs\Install::install()` 方法，完成以下操作：

1. ✅ 复制配置文件到项目目录
2. ✅ 注册插件路由
3. ✅ 复制公共资源文件

**无需任何手动配置！**

### 手动安装

如果自动安装失败，可以手动执行：

```bash
# 1. 复制配置文件
cp -r vendor/dasher/webman-docs/config/plugin/dasher/webman-docs config/plugin/webman/

# 2. 复制公共资源
cp -r vendor/dasher/webman-docs/public/api-docs public/

# 3. 重启 Webman
php start.php restart
```

## 插件结构

```
dasher/webman-docs/
├── src/
│   ├── Install.php              # 插件安装类（必需）
│   ├── Annotation/              # 注解类
│   ├── Controller/              # 控制器
│   ├── Middleware/              # 中间件
│   └── Parser/                  # 解析器
├── config/
│   └── plugin/
│       └── webman/
│           └── api-docs/
│               └── app.php      # 插件配置
├── public/
│   └── api-docs/
│       └── index.html           # UI 页面
├── routes/
│   └── api-docs.php             # 插件路由
└── composer.json                # Composer 配置
```

## Install.php 说明

`src/Install.php` 是 Webman 插件的核心文件，定义了插件的安装和卸载逻辑：

```php
namespace Webman\ApiDocs;

class Install
{
    const WEBMAN_PLUGIN = true;  // 标记为 Webman 插件

    protected static $configPath = [
        'config/plugin/dasher/webman-docs',
    ];

    public static function install()
    {
        static::installByCopy();
    }

    public static function uninstall()
    {
        self::uninstallByCopy();
    }
}
```

### 关键常量

- `WEBMAN_PLUGIN = true`：标记此类为 Webman 插件安装类

### 关键方法

- `install()`：安装插件时调用
- `uninstall()`：卸载插件时调用
- `installByCopy()`：复制配置文件到项目
- `uninstallByCopy()`：删除配置文件

## composer.json 配置

```json
{
    "name": "dasher/webman-docs",
    "type": "library",
    "extra": {
        "webman-plugin": {
            "class": "Webman\\ApiDocs\\Install"
        }
    }
}
```

`extra.webman-plugin.class` 指定了插件安装类的命名空间。

## 插件配置

配置文件位于 `config/plugin/dasher/webman-docs/app.php`：

```php
<?php

return [
    'enable' => true,  // 是否启用插件

    'title' => 'API Documentation',
    'description' => 'Auto-generated API documentation',
    'version' => '1.0.0',

    'controllers' => [
        base_path() . '/app/controller',
    ],

    'route' => [
        'prefix' => '/api-docs',
    ],

    'auth' => [
        'enabled' => false,
        'token' => '',
    ],
];
```

## 插件路由

路由文件位于 `routes/api-docs.php`，Webman 会自动加载：

```php
<?php

use Webman\Route;
use Webman\ApiDocs\Controller\ApiDocsController;

$config = config('plugin.webman.api-docs.app', []);
$prefix = $config['route']['prefix'] ?? '/api-docs';

Route::group($prefix, function () {
    Route::get('/', [ApiDocsController::class, 'index']);
    Route::get('/json', [ApiDocsController::class, 'json']);
    Route::get('/export', [ApiDocsController::class, 'export']);
});
```

## 启用/禁用插件

### 启用插件

修改配置文件：

```php
// config/plugin/dasher/webman-docs/app.php
return [
    'enable' => true,  // 设置为 true
];
```

### 禁用插件

```php
// config/plugin/dasher/webman-docs/app.php
return [
    'enable' => false,  // 设置为 false
];
```

然后重启 Webman：

```bash
php start.php restart
```

## 卸载插件

```bash
composer remove dasher/webman-docs
```

卸载时会自动执行 `Install::uninstall()` 方法，清理配置文件。

## 开发调试

### 本地开发

在 Webman 项目中引用本地插件：

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "/path/to/webman-api-docs"
        }
    ],
    "require": {
        "dasher/webman-docs": "@dev"
    }
}
```

### 查看插件状态

```bash
php start.php status
```

## 常见问题

### Q: 安装后插件未生效？

A: 检查以下几点：
1. 确认 `composer.json` 中正确引用了插件
2. 确认 `Install.php` 中存在 `const WEBMAN_PLUGIN = true;`
3. 重启 Webman 服务
4. 检查 `config/plugin/dasher/webman-docs/` 目录是否存在

### Q: 如何自定义插件配置？

A: 直接编辑 `config/plugin/dasher/webman-docs/app.php` 文件，修改后重启 Webman。

### Q: 插件会覆盖现有配置吗？

A: 不会。如果配置文件已存在，安装时会跳过，不会覆盖。

## 参考文档

- [Webman 插件开发文档](https://webman.workerman.net/doc/zh-cn/plugin/create.html)
- [Webman 插件使用文档](https://webman.workerman.net/doc/zh-cn/plugin/use.html)
