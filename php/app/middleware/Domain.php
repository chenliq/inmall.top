<?php

namespace app\middleware;

use Webman\MiddlewareInterface;
use Webman\Http\Response;
use Webman\Http\Request;

class Domain implements MiddlewareInterface
{
    public function process(Request $request, callable $handler): Response
    {
        $domains = config('domain');

        $appDomain = array_slice(explode('.', $request->host()), 0, -2);
        $appDomain = join('.', $appDomain);

        $request->app = $domains[$appDomain] ?? '';

        return $handler($request);
    }
}