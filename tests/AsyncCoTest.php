<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use JoseChan\SwooleLaravel\Utils\AsyncCo;

class AsyncCoTest extends TestCase
{
    /**
     * 测试协程环境检测
     */
    public function testCoroutineEnvironmentDetection()
    {
        // 测试isCoroutine方法存在
        $this->assertTrue(method_exists(AsyncCo::class, 'isCoroutine'));
        
        // 测试返回值类型
        $isCoroutine = AsyncCo::isCoroutine();
        $this->assertIsBool($isCoroutine);
    }

    /**
     * 测试协程创建
     */
    public function testCoroutineCreation()
    {
        $taskExecuted = false;
        
        // 创建一个简单的任务
        $task = function() use (&$taskExecuted) {
            $taskExecuted = true;
            return '任务完成';
        };
        
        // 测试协程创建
        $coroutine = AsyncCo::coroutine($task);
        
        // 验证协程对象创建
        $this->assertInstanceOf(\JoseChan\SwooleLaravel\Utils\Coroutine::class, $coroutine);
        
        // 在非协程环境下，任务应该立即执行
        $this->assertTrue($taskExecuted);
        $this->assertEquals('任务完成', $coroutine->getResult());
        $this->assertEquals(\JoseChan\SwooleLaravel\Utils\Coroutine::STATUS_FINISH, $coroutine->getStatus());
    }

    /**
     * 测试异常处理
     */
    public function testExceptionHandling()
    {
        $exceptionMessage = '测试异常';
        
        // 创建一个会抛出异常的任务
        $task = function() use ($exceptionMessage) {
            throw new \Exception($exceptionMessage);
        };
        
        $coroutine = AsyncCo::coroutine($task);
        
        // 验证异常处理
        $this->assertEquals(\JoseChan\SwooleLaravel\Utils\Coroutine::STATUS_FAIL, $coroutine->getStatus());
    }
}