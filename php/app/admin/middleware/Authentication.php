<?php

namespace app\admin\middleware;

use app\enum\Status;
use app\logic\AccountLogic;
use app\service\StatusCode;
use app\service\Token;
use Webman\Context;
use Webman\Http\Request;
use Webman\Http\Response;
use Webman\MiddlewareInterface;

class Authentication implements MiddlewareInterface
{
    protected string $urlPrefix = '/admin';
    
    public function process(\support\Request|Request $request, callable $handler): Response
    {
        if (in_array($request->route->getName(), config('auth.ignoreRouteNames', ['login']))) {
            return $handler($request);
        }
        
        $accountLogic = new AccountLogic();
        
        $forbiddenData = [
            'code' => StatusCode::Unauthorized,
            'msg'  => StatusCode::getMsg(StatusCode::Unauthorized),
            'data' => null,
        ];
        
        $token = new Token();
        $data  = $token->getData();
        if (!$data) {
            return json($forbiddenData);
        }
        
        $uri    = $request->path();
        $method = $request->method();
        
        // 判断用户是否存在或状态是否被禁用
        $account = $accountLogic->get($data['id']);
        
        $forbiddenData['code'] = StatusCode::Forbidden;
        $forbiddenData['msg']  = StatusCode::getMsg(StatusCode::Forbidden);
        
        if ($account === StatusCode::NotFound || $account->status == Status::Disable) {
            return json($forbiddenData);
        }
        
        // 开始判断用户访问权限
        if (str_starts_with($uri, $this->urlPrefix)) {
            $uri = substr($uri, strlen($this->urlPrefix));
        }
        $has = $accountLogic->hasPermission($account->id, $method, $uri, $request->route->getName());
        if (!$has) {
            return json($forbiddenData);
        }
        if (is_int($account)) {
            return json([
                'code' => $account,
                'msg'  => StatusCode::getMsg($account),
            ]);
        } else {
            Context::set('account', $account);
        }
        
        // 更新 token 过期时间
        $token->setData(resetToken: false);
        
        Context::set('token', $token);
        
        // 继续执行后续中间件或控制器的action方法
        return $handler($request);
    }
    
}
