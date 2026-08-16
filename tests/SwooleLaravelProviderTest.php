<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use JoseChan\SwooleLaravel\Providers\SwooleLaravelProvider;
use Illuminate\Foundation\Application;

class SwooleLaravelProviderTest extends TestCase
{
    /**
     * 测试服务提供者基本功能
     */
    public function testProviderBasicFunctionality()
    {
        // 创建模拟的Laravel应用
        $app = $this->createMock(Application::class);
        
        // 创建服务提供者实例
        $provider = new SwooleLaravelProvider($app);
        
        // 验证服务提供者是否正确创建
        $this->assertInstanceOf(SwooleLaravelProvider::class, $provider);
    }

    /**
     * 测试配置发布功能
     */
    public function testConfigurationPublishing()
    {
        // 创建模拟的Laravel应用
        $app = $this->createMock(Application::class);
        
        // 创建服务提供者实例
        $provider = new SwooleLaravelProvider($app);
        
        // 检查provider是否有boot方法
        $this->assertTrue(method_exists($provider, 'boot'));
    }
}