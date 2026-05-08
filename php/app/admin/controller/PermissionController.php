<?php

namespace app\admin\controller;

use app\controller\Controller;
use app\logic\PermissionLogic;
use support\Context;
use support\Response;
use support\Request;

class PermissionController extends Controller
{

    /**
     * @param  Request          $request
     * @param  PermissionLogic  $logic
     *
     * @return Response
     */
    public function index(Request $request): Response
    {
        $list = $this->logic->getList(Context::get('account')?->id);

        return $this->success([
                                  'list' => $list,
                              ]);
    }

    public function updateIcon(PermissionLogic $logic, $id)
    {

    }
}
