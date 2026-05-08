<?php

namespace app\admin\controller;

use app\controller\Controller;
use app\logic\PermissionLogic;
use support\Context;
use support\Request;
use support\Response;

class MenuController extends Controller
{

    public function index(Request $request): Response
    {
        $userId = Context::get('account')?->id;

        $permissionLogic = new PermissionLogic();

        $menus = $permissionLogic->getMenu($userId);

        return $this->success($menus);
    }
}
