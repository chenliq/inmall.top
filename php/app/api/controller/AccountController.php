<?php

namespace app\api\controller;

use app\controller\Controller;
use support\Request;
use support\Response;

class AccountController extends Controller
{

    public function index(Request $request): Response
    {
        return $this->success(array_merge($request->all(), ['app' => $request->app]));
    }
}
