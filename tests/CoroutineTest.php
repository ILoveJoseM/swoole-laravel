<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use JoseChan\SwooleLaravel\Utils\Coroutine;
use JoseChan\SwooleLaravel\Utils\AsyncCo;

class CoroutineTest extends TestCase
{
    /**
     * 测试协程基本状态
     */
    public function testCoroutineBasicStates()
    {
        // 测试协程状态常量
        $this->assertEquals(1, Coroutine::STATUS_CREATED);
        $this->assertEquals(2, Coroutine::STATUS_FINISH);
        $this->assertEquals(3, Coroutine::STATUS_FAIL);
        
        // 测试结束状态数组
        $this->assertContains(Coroutine::STATUS_FINISH, Coroutine::$finish);
        $this->assertContains(Coroutine::STATUS_FAIL, Coroutine::$finish);
    }

    /**
     * 测试协程对象创建和基本操作
     */
    public function testCoroutineObjectCreation()
    {
        $coroutine = new Coroutine(123, Coroutine::STATUS_CREATED, 'test_result');
        
        // 测试基本属性设置
        $this->assertEquals(123, $coroutine->getId());
        $this->assertEquals(Coroutine::STATUS_CREATED, $coroutine->getStatus());
        $this->assertEquals('test_result', $coroutine->getResult());
    }

    /**
     * 测试协程结果获取
     */
    public function testCoroutineResultRetrieval()
    {
        $result = '协程执行结果';
        $coroutine = new Coroutine(1, Coroutine::STATUS_FINISH, $result);
        
        $this->assertEquals($result, $coroutine->getResult());
    }

    /**
     * 测试协程异常处理
     */
    public function testCoroutineExceptionHandling()
    {
        $exception = new \Exception('测试异常');
        $coroutine = new Coroutine(1, Coroutine::STATUS_FAIL);
        $coroutine->setException($exception);
        
        // 测试getException方法
        $this->assertSame($exception, $coroutine->getException());
        $this->assertEquals(Coroutine::STATUS_FAIL, $coroutine->getStatus());
    }

    /**
     * 测试异步协程工具类
     */
    public function testAsyncCoroutineUtility()
    {
        // 测试工具类方法存在
        $this->assertTrue(method_exists(AsyncCo::class, 'coroutine'));
        $this->assertTrue(method_exists(AsyncCo::class, 'wait'));
        $this->assertTrue(method_exists(AsyncCo::class, 'isCoroutine'));
    }
}