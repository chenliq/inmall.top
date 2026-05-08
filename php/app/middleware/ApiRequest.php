<?php

namespace app\middleware;

use support\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;

class ApiRequest implements MiddlewareInterface
{
    public function process(Request|\Webman\Http\Request $request, callable $handler): Response
    {
        $request->pageNo   = $request->get('pageNo', 1);
        $request->pageSize = $request->get('pageSize', 20);

        return $handler($request);
    }
}