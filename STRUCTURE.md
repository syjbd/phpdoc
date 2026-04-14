# 项目结构

```
webman-api-docs/
│
├── bin/                          # 命令行工具
│   └── generate-docs.php        # 文档生成 CLI 工具
│
├── config/                       # 配置文件
│   └── plugin/
│       └── webman/
│           └── api-docs/
│               └── app.php      # 主配置文件
│
├── examples/                     # 示例代码
│   ├── UserController.php       # 用户控制器示例
│   └── ProductController.php    # 商品控制器示例
│
├── public/                       # 公共资源
│   └── api-docs/
│       └── index.html           # API 文档 UI 页面
│
├── routes/                       # 路由定义
│   └── api-docs.php             # API 文档路由
│
├── src/                          # 源代码
│   ├── Annotation/              # PHP 注解类
│   │   ├── Auth.php            # 认证注解
│   │   ├── BodyParam.php       # 请求体参数注解
│   │   ├── Endpoint.php        # API 端点注解
│   │   ├── Group.php           # 分组注解
│   │   ├── Header.php          # 请求头注解
│   │   ├── QueryParam.php      # 查询参数注解
│   │   └── Response.php        # 响应注解
│   │
│   ├── Controller/              # 控制器
│   │   └── ApiDocsController.php  # 文档控制器
│   │
│   ├── Middleware/              # 中间件
│   │   └── AuthMiddleware.php  # 认证中间件
│   │
│   └── Parser/                  # 解析器
│       ├── AnnotationParser.php # 注解解析器
│       └── RouteScanner.php    # 路由扫描器
│
├── composer.json                 # Composer 配置
├── README.md                     # 项目说明
├── INSTALL.md                    # 安装指南
├── QUICKSTART.md                 # 快速开始
├── CHANGELOG.md                  # 更新日志
├── LICENSE                       # MIT 许可证
└── .gitignore                    # Git 忽略文件
```

## 核心组件说明

### 1. Annotation（注解）

位于 `src/Annotation/` 目录，提供 PHP 8 Attributes 和 DocBlock 两种注解方式：

- **Group**: 定义 API 分组
- **Endpoint**: 定义 API 端点
- **QueryParam**: 定义 URL 查询参数
- **BodyParam**: 定义请求体参数
- **Header**: 定义请求头
- **Response**: 定义响应
- **Auth**: 定义认证配置

### 2. Parser（解析器）

位于 `src/Parser/` 目录：

- **AnnotationParser**: 解析控制器中的注解，支持 PHP 8 Attributes 和传统 DocBlock
- **RouteScanner**: 扫描控制器目录，提取所有 API 端点信息

### 3. Controller（控制器）

位于 `src/Controller/` 目录：

- **ApiDocsController**: 提供三个主要端点
  - `index()`: 返回 HTML UI 页面
  - `json()`: 返回 JSON 格式文档
  - `export()`: 导出 OpenAPI/Swagger 格式

### 4. Middleware（中间件）

位于 `src/Middleware/` 目录：

- **AuthMiddleware**: 可选的访问认证中间件

### 5. UI（用户界面）

位于 `public/api-docs/index.html`：

- Apifox/Hoppscotch 风格的现代化界面
- 响应式设计，支持移动端
- 实时搜索功能
- 在线 API 测试
- 导出功能

## 工作流程

```
1. 用户在控制器中添加注解
         ↓
2. RouteScanner 扫描控制器目录
         ↓
3. AnnotationParser 解析注解
         ↓
4. 生成结构化文档数据
         ↓
5. ApiDocsController 提供访问
         ↓
6. UI 页面展示文档
```

## 数据流

```
控制器注解 → 解析器 → 文档数据 → JSON API → UI 展示
                                    ↓
                              OpenAPI 导出
```

## 扩展点

### 添加新注解

1. 在 `src/Annotation/` 创建新注解类
2. 在 `AnnotationParser` 中添加解析逻辑
3. 在 UI 中添加显示支持

### 自定义 UI

修改 `public/api-docs/index.html` 文件

### 添加导出格式

在 `ApiDocsController::export()` 中添加新的导出格式支持

### 自定义扫描逻辑

继承或修改 `RouteScanner` 类

## 依赖说明

- **php >= 8.0**: 推荐使用 PHP 8+ 以获得完整的 Attributes 支持
- **nikic/php-parser**: PHP 代码解析（可选，用于高级功能）
- **doctrine/annotations**: DocBlock 注解支持（可选）

## 兼容性

- ✅ Webman 1.x
- ✅ PHP 8.0+
- ⚠️ PHP 7.x（仅支持 DocBlock 注解）
- ✅ 所有主流浏览器

## 性能优化建议

1. **生产环境启用缓存**
   ```php
   'cache' => [
       'enabled' => true,
       'ttl' => 3600,
   ]
   ```

2. **限制扫描目录**
   ```php
   'controllers' => [
       base_path() . '/app/controller/Api', // 只扫描特定目录
   ]
   ```

3. **启用认证保护**
   ```php
   'auth' => [
       'enabled' => true,
       'token' => 'your-secret-token',
   ]
   ```

## 安全考虑

- 生产环境建议启用认证
- 不要暴露内部 API 文档
- 使用环境变量存储敏感配置
- 定期更新依赖包
