<?php

namespace app\admin\middleware;

use app\service\Token;
use Nette\Utils\JsonException;
use support\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;

class ApiResponse implements MiddlewareInterface
{
    /**
     * @param  Request|\Webman\Http\Request  $request
     * @param  callable                      $handler
     *
     * @return Response
     * @throws JsonException
     */
    public function process(Request|\Webman\Http\Request $request, callable $handler): Response
    {
        /**
         * @var Response $response
         */
        $response = $handler($request);

        //$tokenData = $request->tokenData;
        //
        //$token = new Token();
        //$tokenStr = $token->encode($tokenData);
        //$response->withHeaders(
        //    [
        //        $token->getTokenHeaderKey() => $tokenStr,
        //    ]
        //);

        return $response;
    }
}
