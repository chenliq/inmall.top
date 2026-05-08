<?php

namespace app\admin;

use app\service\StatusCode;
use support\exception\Handler;
use Throwable;
use Webman\Http\Request;
use Webman\Http\Response;

class ExceptionHandler extends Handler
{

    /**
     * 记录日志
     *
     * @param  Throwable  $exception
     *
     */
    public function report(Throwable $exception): void
    {
        parent::report($exception);
    }

    /**
     * 渲染返回
     *
     * @param  Request    $request
     * @param  Throwable  $exception
     *
     * @return Response
     */
    public function render(Request $request, Throwable $exception): Response
    {
        $code = $exception->getCode();

        // 请求错误
        if ($code == StatusCode::BadRequest) {
            $data = [
                'code' => $code,
                'msg'  => $exception->getMessage(),
            ];
            return json($data);
        }

        //ajax请求返回json数据
        if ($request->expectsJson()) {
            $msg = $exception->getMessage();
            // 特殊处理
            if (str_contains($msg, 'confirmPassword 必须等于 "password"')) {
                $msg = '确认密码 必须等于 密码';
            }
            $data = [
                'code' => $code ?: 500,
                'msg'  => $msg,
            ];

            if (config('app.debug')) {
                $data['trace'] = $exception->getTrace();
            }

            return json($data);
        }

        // 页面请求返回500.html模版
        return view('500', ['exception' => $exception], '')->withStatus(500);
    }
}