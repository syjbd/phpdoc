# Webman 插件规范适配说明

## 修改概述

根据 [Webman 官方插件开发规范](https://webman.workerman.net/doc/zh-cn/plugin/create.html)，对项目进行了全面改造，使其成为标准的 Webman 插件。

## 主要改动

### 1. 新增 Install.php ✅

**文件位置**: `src/Install.php`

**功能**:
- 实现 Webman 插件自动安装逻辑
- 自动复制配置文件到项目目录
- 支持插件卸载和清理

**关键代码**:
```php
class Install
{
    const WEBMAN_PLUGIN = true;  // 必需常量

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

### 2. 更新 composer.json ✅

**主要变更**:

```json
{
    "extra": {
        "webman-plugin": {
            "class": "Webman\\ApiDocs\\Install"  // 指定安装类
        }
    },
    "require": {
        "workerman/webman-framework": "^1.0"  // 添加 Webman 依赖
    },
    "suggest": {
        "nikic/php-parser": "...",
        "doctrine/annotations": "..."
    }
}
```

**变更说明**:
- 移除 `extra.webman` 配置
- 添加 `extra.webman-plugin.class` 指向 Install 类
- 将可选依赖移至 `suggest` 字段
- 添加 `workerman/webman-framework` 依赖

### 3. 简化安装流程 ✅

**之前**（需要手动配置）:
```bash
composer require dasher/webman-docs
cp vendor/.../config/... config/...
手动配置路由
```

**现在**（一键安装）:
```bash
composer require dasher/webman-docs
# 完成！重启 Webman 即可使用
```

### 4. 更新文档 ✅

**更新的文档**:
- `README.md` - 强调零配置安装
- `INSTALL.md` - 添加 Webman 插件安装说明
- `QUICKSTART.md` - 简化为 3 分钟快速上手
- 新增 `WEBMAN-PLUGIN.md` - Webman 插件详细说明

## Webman 插件特性

### 自动安装机制

当用户执行 `composer require dasher/webman-docs` 时：

1. Composer 下载包到 `vendor/dasher/webman-docs/`
2. Webman 检测到 `WEBMAN_PLUGIN = true`
3. 自动调用 `Install::install()` 方法
4. 复制配置文件到项目目录
5. 自动注册路由
6. 复制公共资源文件

### 配置文件位置

```
项目根目录/
└── config/
    └── plugin/
        └── webman/
            └── api-docs/
                └── app.php  ← 自动复制到这里
```

### 路由自动注册

插件的 `routes/api-docs.php` 会被 Webman 自动加载，无需手动配置。

路由前缀：`/api-docs`

访问地址：`http://your-domain/api-docs`

## 用户使用流程对比

### 改造前 ❌

```bash
# 1. 安装包
composer require dasher/webman-docs

# 2. 手动复制配置
cp vendor/dasher/webman-docs/config/... config/...

# 3. 手动配置路由
编辑 config/route.php，添加 require

# 4. 重启服务
php start.php restart

# 5. 访问文档
http://domain/api-docs
```

### 改造后 ✅

```bash
# 1. 安装包
composer require dasher/webman-docs

# 2. 重启服务
php start.php restart

# 3. 访问文档
http://domain/api-docs
```

**减少了 3 个手动步骤！**

## 技术细节

### Install.php 工作原理

```php
// 安装时
Install::install()
  → installByCopy()
    → 遍历 $configPath 数组
      → 复制每个配置目录到项目

// 卸载时
Install::uninstall()
  → uninstallByCopy()
    → 删除配置目录
```

### 配置优先级

1. 项目配置：`config/plugin/dasher/webman-docs/app.php`
2. 默认配置：插件内置配置

如果项目配置存在，优先使用项目配置。

### 插件启用/禁用

通过配置文件控制：

```php
// config/plugin/dasher/webman-docs/app.php
return [
    'enable' => false,  // 禁用插件
];
```

## 兼容性说明

### 向后兼容

- ✅ 保留所有原有功能
- ✅ 注解系统完全兼容
- ✅ API 接口无变化
- ✅ UI 界面无变化

### 环境要求

- PHP >= 8.0
- Webman >= 1.0
- Composer

## 测试验证

### 安装测试

```bash
# 创建新的 Webman 项目
composer create-project workerman/webman test-project

# 进入项目
cd test-project

# 安装插件
composer require dasher/webman-docs

# 检查配置文件是否复制
ls config/plugin/dasher/webman-docs/

# 启动服务
php start.php start

# 访问文档
curl http://localhost:8787/api-docs
```

### 卸载测试

```bash
# 卸载插件
composer remove dasher/webman-docs

# 检查配置是否清理
ls config/plugin/dasher/webman-docs/  # 应该不存在
```

## 优势总结

### 对用户

1. **更简单的安装** - 一条命令搞定
2. **零配置启动** - 无需手动配置
3. **标准化体验** - 符合 Webman 生态习惯
4. **易于管理** - 统一的插件管理方式

### 对开发者

1. **规范的开发流程** - 遵循官方标准
2. **更好的可维护性** - 清晰的项目结构
3. **易于分发** - Packagist 直接发布
4. **社区认可** - 符合 Webman 最佳实践

## 参考资源

- [Webman 插件开发文档](https://webman.workerman.net/doc/zh-cn/plugin/create.html)
- [Webman 插件使用文档](https://webman.workerman.net/doc/zh-cn/plugin/use.html)
- [Webman 官方文档](https://webman.workerman.net/)

---

**改造完成时间**: 2024-01-XX
**版本**: v1.0.0
**状态**: ✅ 完全符合 Webman 插件规范
