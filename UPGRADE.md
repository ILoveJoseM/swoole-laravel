# Laravel 5.6.x 到 8.5.x 升级指南

## 概述

本文档记录了将swoole-laravel组件从Laravel 5.6.x升级到8.5.x的主要变更。

## 主要变更

### 1. PHP版本要求更新

- **之前**: PHP ^7.2
- **现在**: PHP ^7.4|^8.0

### 2. Laravel框架版本更新

- **之前**: laravel/framework ^5.6
- **现在**: laravel/framework ^8.5

### 3. 代码兼容性更新

#### LaravelServer.php 重大更新

`src/Server/LaravelServer.php` 文件进行了大量更新以适配Laravel 8.x：

1. **请求处理逻辑重构**
   - 不再直接使用`\Illuminate\Http\Request::capture()`
   - 改为手动创建请求对象，更好地控制请求参数
   - 正确处理GET、POST、COOKIE、FILES和SERVER参数

2. **响应头处理优化**
   - 使用`headers->getPresets()`方法获取响应头
   - 使用`getContent()`方法获取响应内容

3. **服务器变量处理增强**
   - 添加了必要的默认服务器变量设置
   - 正确处理HTTP头转换为服务器变量

#### Coroutine.php 改进

- 添加了`getException()`方法用于获取协程异常对象
- 优化了`join()`方法的异常处理逻辑

### 4. 测试覆盖

添加了完整的单元测试套件：

1. **LaravelServerTest.php** - 测试服务器请求处理逻辑
2. **SwooleLaravelProviderTest.php** - 测试服务提供者功能
3. **CoroutineTest.php** - 测试协程基础功能
4. **AsyncCoTest.php** - 测试异步协程工具类

### 5. 测试依赖

添加了以下开发依赖：

- `phpunit/phpunit: ^9.0`
- `mockery/mockery: ^1.4`
- `orchestra/testbench: ^6.0`

## 兼容性注意事项

1. **协程功能保持不变** - 所有协程相关的API保持向后兼容
2. **配置文件发布** - 服务提供者的文件发布功能保持不变
3. **Swoole集成** - 与Swoole的集成逻辑保持不变，仅更新了Laravel特定部分

## 运行测试

```bash
# 安装依赖
composer install

# 运行测试
./vendor/bin/phpunit
```

## 使用方法

升级后的组件使用方法与之前相同：

```php
// 使用SwooleLaravelProvider
providers => [
    JoseChan\SwooleLaravel\Providers\SwooleLaravelProvider::class,
]

// 启动服务器
php server.php
```

## 注意事项

1. 确保你的项目运行环境满足PHP 7.4+的要求
2. 运行前需要安装所有依赖：`composer install`
3. 如果遇到问题，请检查Laravel 8.x的官方迁移文档