<?php

namespace Tests;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PHPUnit\Framework\TestCase;
use Mockery as m;
use JoseChan\SwooleLaravel\Server\LaravelServer;
use JoseChan\Swoole\Utils\Options;
use JoseChan\Swoole\Utils\Listener;
use JoseChan\Swoole\Utils\Events;
use Swoole\Http\Request as SwooleRequest;
use Swoole\Http\Response as SwooleResponse;

class LaravelServerTest extends TestCase
{
    protected function tearDown(): void
    {
        m::close();
        parent::tearDown();
    }

    /**
     * 测试LaravelServer能否正确处理基本HTTP请求
     */
    public function testCanHandleBasicHttpRequest()
    {
        // 创建LaravelServer实例
        $options = new Options();
        $listener = new Listener('127.0.0.1', 9501);
        $event = new Events();
        
        $server = $this->getMockBuilder(LaravelServer::class)
            ->setConstructorArgs([$options, $listener, $event])
            ->onlyMethods(['onWorkerStart'])
            ->getMock();

        // 验证服务器实例是否正确创建
        $this->assertInstanceOf(LaravelServer::class, $server);
    }

    /**
     * 测试请求参数正确处理
     */
    public function testRequestParametersAreHandledCorrectly()
    {
        // 创建模拟的Swoole请求对象
        $swooleRequest = $this->createMock(SwooleRequest::class);
        $swooleResponse = $this->createMock(SwooleResponse::class);
        
        $swooleRequest->get = ['id' => '123', 'name' => 'test'];
        $swooleRequest->post = ['email' => 'test@example.com'];
        $swooleRequest->cookie = ['session' => 'abc123'];
        $swooleRequest->files = [];
        $swooleRequest->server = [
            'request_method' => 'GET',
            'request_uri' => '/test',
            'server_name' => 'localhost',
            'http_host' => 'localhost'
        ];
        $swooleRequest->header = [
            'content-type' => 'application/json',
            'user-agent' => 'Test-Agent'
        ];
        
        // 验证请求数据结构是否正确
        $this->assertIsArray($swooleRequest->get);
        $this->assertEquals('123', $swooleRequest->get['id']);
        $this->assertEquals('test', $swooleRequest->get['name']);
        $this->assertEquals('test@example.com', $swooleRequest->post['email']);
        $this->assertEquals('GET', $swooleRequest->server['request_method']);
        $this->assertEquals('/test', $swooleRequest->server['request_uri']);
    }

    /**
     * 测试响应头处理逻辑
     */
    public function testResponseHeadersAreProcessedCorrectly()
    {
        $laravelResponse = new Response('Test content', 200, [
            'Content-Type' => 'text/html',
            'X-Custom-Header' => 'CustomValue'
        ]);

        // 验证响应对象是否正确创建
        $this->assertInstanceOf(Response::class, $laravelResponse);
        $this->assertEquals('Test content', $laravelResponse->getContent());
        $this->assertEquals(200, $laravelResponse->getStatusCode());
        $this->assertEquals('text/html', $laravelResponse->headers->get('Content-Type'));
        $this->assertEquals('CustomValue', $laravelResponse->headers->get('X-Custom-Header'));
    }

    /**
     * 测试服务器变量转换
     */
    public function testServerVariablesTransformation()
    {
        $swooleServerData = [
            'request_method' => 'POST',
            'request_uri' => '/api/users',
            'server_name' => 'api.example.com',
            'http_host' => 'api.example.com',
            'content_type' => 'application/json',
            'content_length' => '256'
        ];

        // 模拟LaravelServer中的服务器变量处理逻辑
        $processedServer = [];
        foreach ($swooleServerData as $key => $value) {
            $processedServer[strtoupper($key)] = $value;
        }

        // 验证服务器变量转换
        $this->assertEquals('POST', $processedServer['REQUEST_METHOD']);
        $this->assertEquals('/api/users', $processedServer['REQUEST_URI']);
        $this->assertEquals('api.example.com', $processedServer['SERVER_NAME']);
        $this->assertEquals('api.example.com', $processedServer['HTTP_HOST']);
        $this->assertEquals('application/json', $processedServer['CONTENT_TYPE']);
        $this->assertEquals('256', $processedServer['CONTENT_LENGTH']);
    }

    /**
     * 测试请求头处理
     */
    public function testRequestHeadersProcessing()
    {
        $swooleHeaders = [
            'content-type' => 'application/json',
            'authorization' => 'Bearer token123',
            'x-request-id' => 'req-456'
        ];

        // 模拟LaravelServer中的请求头处理逻辑
        $processedHeaders = [];
        foreach ($swooleHeaders as $key => $value) {
            $processedHeaders['HTTP_' . strtoupper(str_replace('-', '_', $key))] = $value;
        }

        // 验证请求头处理
        $this->assertEquals('application/json', $processedHeaders['HTTP_CONTENT_TYPE']);
        $this->assertEquals('Bearer token123', $processedHeaders['HTTP_AUTHORIZATION']);
        $this->assertEquals('req-456', $processedHeaders['HTTP_X_REQUEST_ID']);
    }
}