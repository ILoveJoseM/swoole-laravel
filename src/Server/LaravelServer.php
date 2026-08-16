<?php
/**
 * Created by PhpStorm.
 * User: chenyu
 * Date: 2022-03-03
 * Time: 18:16
 */

namespace JoseChan\SwooleLaravel\Server;


use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Application;
use JoseChan\Swoole\Utils\HttpServer;
use JoseChan\Swoole\Utils\Traits\ServerTrait;
use Swoole\Http\Request;
use Swoole\Http\Response;
use Swoole\Server;

/**
 * http服务器
 * Class LaravelServer
 * @package JoseChan\SwooleLaravel\Server
 */
class LaravelServer extends HttpServer
{
    use ServerTrait;

    /** @var Application $app */
    private $app;
    /** @var \Illuminate\Contracts\Http\Kernel $kernel */
    private $kernel;

    /**
     * worker进程启动回调
     * worker启动时，初始化laravel框架
     * @param Server $server
     * @param int $workerId
     */
    protected function onWorkerStart(Server $server, int $workerId)
    {
        // 这个用来初始化laravel框架
        if (!$server->taskworker) {
            // 开启自动协程
//            \Swoole\Coroutine::set(["hook_flags" => SWOOLE_HOOK_ALL|SWOOLE_HOOK_CURL, "enable_preemptive_scheduler" => true]);
            $this->app = require_once ROOT_PATH . 'bootstrap/app.php';
            $this->kernel = $this->app->make(Kernel::class);
        }
    }

    /**
     * 接收http请求
     * 处理将swoole的http请求对象映射成laravel的http请求对象
     * 并且将laravel的http响应对象，通过swoole的http响应对象发出去
     * @param Request $request
     * @param Response $response
     * @return mixed|void
     */
    protected function onRequest(Request $request, Response $response)
    {
        // 处理请求数据
        $get = $request->get ?? [];
        $post = $request->post ?? [];
        $cookie = $request->cookie ?? [];
        $files = $request->files ?? [];
        $server = [];
        
        foreach ($request->server as $key => $value) {
            $server[strtoupper($key)] = $value;
        }
        
        // 确保必要的服务器变量存在
        $server['REQUEST_METHOD'] = $server['REQUEST_METHOD'] ?? 'GET';
        $server['REQUEST_URI'] = $server['REQUEST_URI'] ?? '/';
        $server['SERVER_NAME'] = $server['SERVER_NAME'] ?? 'localhost';
        $server['HTTP_HOST'] = $server['HTTP_HOST'] ?? 'localhost';
        
        // 处理请求头
        $headers = [];
        foreach ($request->header ?? [] as $key => $value) {
            $headers['HTTP_' . strtoupper(str_replace('-', '_', $key))] = $value;
        }
        $server = array_merge($server, $headers);
        
        // 创建Laravel请求对象
        $laravel_request = new \Illuminate\Http\Request(
            $get,
            $post,
            [],
            $cookie,
            $files,
            $server
        );
        
        if ($server['REQUEST_METHOD'] === 'POST') {
            $laravel_request = $laravel_request->withContent($request->rawContent() ?? '');
        }
        
        // 处理请求并获取响应
        /** @var \Illuminate\Http\Response $laravel_response */
        $laravel_response = $this->kernel->handle($laravel_request);
        
        // 设置响应头
        foreach ($laravel_response->headers->getPresets() as $key => $values) {
            foreach ($values as $value) {
                $response->header($key, $value);
            }
        }
        
        // 发送响应
        $response->end($laravel_response->getContent());

        // 终止请求
        $this->kernel->terminate($laravel_request, $laravel_response);

        return;
    }
}
