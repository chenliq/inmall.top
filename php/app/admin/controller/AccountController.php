<?php

namespace app\admin\controller;

use app\controller\Controller;
use app\logic\AccountLogic;
use app\logic\BaseInterface;
use support\Context;
use support\exception\BusinessException;
use support\Request;
use support\Response;

class AccountController extends Controller
{

    protected BaseInterface|AccountLogic|null $logic;

    /**
     * 新建后台账号
     *
     * @param  Request       $request
     * @param  AccountLogic  $logic
     *
     * @return Response
     * @throws BusinessException
     */
    public function create(Request $request): Response
    {
        $result = $this->logic->save($this->inputDto($request, 'account.create'), isCreate: true);

        return $this->response($result);
    }

    /**
     * 修改后台账号
     *
     * @param  Request       $request
     * @param                $id
     *
     * @return Response
     * @throws BusinessException
     */
    public function update(Request $request, $id): Response
    {
        $data   = $this->inputDto($request, 'account.update');
        $result = $this->logic->save($data, $id);

        return $this->response($result);
    }

    /**
     * 删除账号（含批量删除）
     *
     * @param  Request  $request
     * @param  string   $id
     *
     * @return Response
     * @throws BusinessException
     */
    public function delete(Request $request, string $id = ''): Response
    {
        if ($id) {
            $ids = $id;
        } else {
            $data = $this->inputDto($request, 'account.batchDelete');
            $ids  = $data['ids'];
        }
        $result = $this->logic->delete($ids);

        return $this->response($result);
    }

    /**
     * @throws BusinessException
     */
    public function changePassword(Request $request): Response
    {
        $isMine = $request->route->param('isMine');
        if ($isMine) {
            $validate = 'account.changeMyPassword';
        } else {
            $validate = 'account.changePassword';
        }

        $data = $this->inputDto($request, $validate);
        if ($isMine) {
            $data['id'] = Context::get('account')?->id;
        }

        $result = $this->logic->changePassword($data, $isMine);

        return $this->response($result);
    }

    /**
     * 角色列表（带有账号是否已拥有角色的标志）
     *
     * @param  string  $id
     *
     * @return Response
     */
    public function roles(string $id): Response
    {
        $roles = $this->logic->getRoles($id);

        return $this->response($roles);
    }

    /**
     * 给账号分配角色
     *
     * @throws BusinessException
     */
    public function allotRoles(Request $request, $id): Response
    {
        $data = $this->inputDto($request, 'account.allotRoles');

        $roleIds = $data['roleIds'];

        $result = $this->logic->allotRoles($id, $roleIds);

        return $this->response($result);
    }

}
