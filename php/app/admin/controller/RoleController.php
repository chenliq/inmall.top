<?php

namespace app\admin\controller;

use app\controller\Controller;
use app\logic\RoleLogic;
use support\exception\BusinessException;
use support\Response;
use support\Request;

class RoleController extends Controller
{

    /**
     * 角色列表（带有账号是否已拥有角色的标志）
     *
     * @param  RoleLogic  $logic
     * @param  string     $roleId
     *
     * @return Response
     */
    public function permissions(RoleLogic $logic, int $id): Response
    {
        $roles = $logic->getPermissions($id);

        return $this->response($roles);
    }

    /**
     * 分配权限
     *
     * @param  Request    $request
     * @param  RoleLogic  $logic
     * @param             $id
     *
     * @return Response
     * @throws BusinessException
     */
    public function allotPermissions(Request $request, RoleLogic $logic, $id): Response
    {
        $data = $this->inputDto($request, 'role.allotPermissions');

        $permissionIds = $data['permissionIds'];

        $result = $logic->allotPermissions($id, $permissionIds);

        return $this->response($result);
    }

}
