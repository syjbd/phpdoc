# Webman API Docs - 完整使用指南

## 目录

- [安装](#安装)
- [配置](#配置)
- [基本用法](#基本用法)
- [注解说明](#注解说明)
- [高级功能](#高级功能)
- [API 参考](#api-参考)
- [常见问题](#常见问题)

---

## 安装

### 方式一：Composer 安装（推荐）

```bash
composer require dasher/webman-docs
```

**Webman 插件系统会自动完成以下操作：**
1. ✅ 复制配置文件到 `config/plugin/dasher/webman-docs/`
2. ✅ 注册 API 文档路由
3. ✅ 复制公共资源文件

**无需任何手动配置，重启 Webman 即可使用！**

### 方式二：手动安装

如果自动安装失败，可以手动配置：

#### 1. 复制配置文件

```bash
cp -r vendor/dasher/webman-docs/config/plugin/dasher/webman-docs config/plugin/webman/
```

#### 2. 复制公共资源

```bash
cp -r vendor/dasher/webman-docs/public/api-docs public/
```

#### 3. 确认路由已加载

Webman 插件系统会自动加载路由，无需手动配置。

---

## 配置

编辑 `config/plugin/dasher/webman-docs/app.php`:

```php
<?php

return [
    'enable' => true,

    // 文档基本信息
    'title' => '我的 API 文档',
    'description' => '项目 API 文档',
    'version' => '1.0.0',

    // 要扫描的控制器目录
    'controllers' => [
        base_path() . '/app/controller',
    ],

    // API 服务器地址
    'servers' => [
        [
            'url' => 'https://api.example.com',
            'description' => '生产环境',
        ],
        [
            'url' => 'https://staging-api.example.com',
            'description' => '测试环境',
        ],
    ],

    // 认证配置
    'auth' => [
        'enabled' => false,  // 是否启用访问认证
        'type' => 'bearer',
        'token' => env('API_DOCS_TOKEN', 'your-secret-token'),
    ],

    // UI 配置
    'ui' => [
        'theme' => 'light',
        'show_try_it' => true,  // 显示在线测试功能
        'show_export' => true,  // 显示导出按钮
    ],

    // 路由配置
    'route' => [
        'prefix' => '/api-docs',  // 文档访问路径
        'middleware' => [],        // 额外中间件
    ],

    // 排除的控制器或方法
    'exclude' => [
        // 'App\Controller\Admin\*',
        // '*.internal',
    ],
];
```

---

## 基本用法

### 1. 在控制器中添加注解

```php
<?php

namespace app\controller;

use support\Request;
use Webman\ApiDocs\Annotation as Api;

/**
 * @Api\Group(name="商品管理", description="商品相关接口")
 */
#[Api\Group(name: '商品管理', description: '商品相关接口')]
class ProductController
{
    /**
     * @Api\Endpoint(
     *     path="/api/products",
     *     method="GET",
     *     summary="获取商品列表"
     * )
     * @Api\QueryParam(name="page", type="integer", example=1)
     * @Api\QueryParam(name="limit", type="integer", example=10)
     */
    #[Api\Endpoint(path: '/api/products', method: 'GET', summary: '获取商品列表')]
    #[Api\QueryParam(name: 'page', type: 'integer', example: 1)]
    #[Api\QueryParam(name: 'limit', type: 'integer', example: 10)]
    public function index(Request $request)
    {
        return json(['code' => 200, 'data' => []]);
    }
}
```

### 2. 访问文档

浏览器打开：`http://your-domain/api-docs`

### 3. 导出文档

```bash
# 导出为 JSON
php vendor/bin/generate-docs.php --output docs/api.json

# 导出为 YAML
php vendor/bin/generate-docs.php --output docs/api.yaml --format yaml
```

---

## 注解说明

### @Api\Group

定义 API 分组，用于组织相关的接口。

**属性：**
- `name` (string, 必填): 分组名称
- `description` (string): 分组描述
- `tags` (array): 标签
- `hidden` (bool): 是否隐藏

**示例：**
```php
#[Api\Group(
    name: '订单管理',
    description: '订单创建、查询、取消等操作'
)]
```

### @Api\Endpoint

定义 API 端点。

**属性：**
- `path` (string, 必填): API 路径
- `method` (string): HTTP 方法 (GET, POST, PUT, DELETE, PATCH)，默认 GET
- `summary` (string): 接口简述
- `description` (string): 详细描述
- `tags` (array): 标签
- `deprecated` (bool): 是否已弃用
- `operationId` (string): 操作 ID
- `order` (int): 排序权重

**示例：**
```php
#[Api\Endpoint(
    path: '/api/orders/{id}',
    method: 'GET',
    summary: '获取订单详情',
    description: '根据订单 ID 获取详细信息',
    order: 1
)]
```

### @Api\QueryParam

定义 URL 查询参数。

**属性：**
- `name` (string, 必填): 参数名
- `type` (string): 数据类型 (string, integer, number, boolean, array)
- `required` (bool): 是否必填
- `default` (mixed): 默认值
- `example` (mixed): 示例值
- `description` (string): 参数描述
- `enum` (array): 枚举值
- `min`, `max` (int): 数值范围
- `minLength`, `maxLength` (int): 字符串长度
- `pattern` (string): 正则表达式

**示例：**
```php
#[Api\QueryParam(
    name: 'status',
    type: 'string',
    required: false,
    example: 'active',
    description: '状态筛选',
    enum: ['active', 'inactive', 'pending']
)]
```

### @Api\BodyParam

定义请求体参数（JSON Body）。

**属性：** 同 QueryParam，额外支持：
- `format` (string): 数据格式 (email, url, date, datetime)
- `schema` (array): 自定义 Schema

**示例：**
```php
#[Api\BodyParam(
    name: 'email',
    type: 'string',
    required: true,
    example: 'user@example.com',
    description: '用户邮箱',
    format: 'email'
)]
```

### @Api\Header

定义请求头参数。

**属性：** 同 QueryParam

**示例：**
```php
#[Api\Header(
    name: 'X-Custom-Header',
    type: 'string',
    required: false,
    example: 'custom-value',
    description: '自定义请求头'
)]
```

### @Api\Response

定义响应。

**属性：**
- `status` (int): HTTP 状态码
- `description` (string): 响应描述
- `schema` (array): 响应数据结构
- `examples` (array): 响应示例

**示例：**
```php
#[Api\Response(
    status: 200,
    description: '成功',
    schema: [
        'code' => 200,
        'message' => 'success',
        'data' => [
            'id' => 1,
            'name' => '示例'
        ]
    ]
)]
```

### @Api\Auth

定义认证配置。

**属性：**
- `type` (string): 认证类型 (bearer, api_key, basic, oauth2)
- `scheme` (string): Scheme (Bearer, Basic)
- `bearerFormat` (string): Token 格式 (JWT)
- `name` (string): 参数名
- `in` (string): 位置 (header, query, cookie)
- `scopes` (array): OAuth2 作用域
- `required` (bool): 是否必需

**示例：**
```php
#[Api\Auth(type: 'bearer', scheme: 'Bearer', bearerFormat: 'JWT')]
```

---

## 高级功能

### 1. 认证保护

启用文档访问认证：

```php
// config/plugin/dasher/webman-docs/app.php
'auth' => [
    'enabled' => true,
    'token' => 'your-secret-token-here',
],
```

访问时添加 Header：
```
Authorization: Bearer your-secret-token-here
```

或在 URL 中添加参数：
```
http://your-domain/api-docs?token=your-secret-token-here
```

### 2. 自定义中间件

```php
'route' => [
    'middleware' => [
        \app\middleware\YourCustomMiddleware::class,
    ],
],
```

### 3. 多环境配置

```php
// .env
API_DOCS_ENABLED=true
API_DOCS_TOKEN=production-token

// config/plugin/dasher/webman-docs/app.php
'enable' => env('API_DOCS_ENABLED', false),
'auth' => [
    'enabled' => true,
    'token' => env('API_DOCS_TOKEN'),
],
```

### 4. 排除特定控制器

```php
'exclude' => [
    'App\Controller\Admin\*',  // 排除所有 Admin 控制器
    '*.Internal',               // 排除所有 Internal 结尾的方法
],
```

### 5. OpenAPI/Swagger 导出

```bash
# 导出为 OpenAPI 3.0 JSON
curl http://your-domain/api-docs/export?format=json > openapi.json

# 导出为 YAML
curl http://your-domain/api-docs/export?format=yaml > openapi.yaml
```

---

## API 参考

### 内置路由

| 路径 | 方法 | 说明 |
|------|------|------|
| `/api-docs` | GET | 文档 UI 页面 |
| `/api-docs/json` | GET | 获取 JSON 格式文档 |
| `/api-docs/export` | GET | 导出 OpenAPI 文档 |

### 返回数据结构

```json
{
  "success": true,
  "data": {
    "info": {
      "title": "API Documentation",
      "description": "",
      "version": "1.0.0"
    },
    "groups": [
      {
        "name": "用户管理",
        "description": "用户相关接口"
      }
    ],
    "endpoints": [
      {
        "path": "/api/users",
        "method": "GET",
        "summary": "获取用户列表",
        "description": "",
        "tags": ["用户管理"],
        "parameters": {
          "query": [
            {
              "name": "page",
              "type": "integer",
              "required": false,
              "example": 1,
              "description": "页码"
            }
          ],
          "body": [],
          "header": []
        },
        "responses": [
          {
            "status": 200,
            "description": "成功",
            "schema": {}
          }
        ]
      }
    ]
  }
}
```

---

## 常见问题

### Q: 文档页面空白？

A: 检查以下几点：
1. 确认路由已正确加载
2. 检查控制器目录配置是否正确
3. 查看 Webman 日志是否有错误

### Q: 注解不生效？

A: 确保：
1. 使用了正确的命名空间 `Webman\ApiDocs\Annotation`
2. PHP 版本 >= 8.0（使用 Attributes）
3. 注解语法正确

### Q: 如何自定义 UI？

A: 复制并修改 `public/api-docs/index.html` 文件。

### Q: 支持 PHP 7 吗？

A: 建议使用 PHP 8.0+ 以获得完整的 Attributes 支持。PHP 7 可以使用 DocBlock 注解（`@Api\Endpoint` 等）。

### Q: 如何集成到现有项目？

A: 
1. 安装包
2. 在现有控制器中添加注解
3. 访问 `/api-docs` 查看文档

---

## 示例项目

查看 `examples/` 目录获取完整的示例代码。

---

## License

MIT License
