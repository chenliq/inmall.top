<?php

namespace app\logic;

use app\enum\App;
use app\enum\Status;
use app\model\AccountRole;
use app\model\Permission;
use app\model\RolePermission;

class PermissionLogic extends Base
{

    public function getList($accountId = null, $roleId = null): array
    {
        $isSuperAdmin   = false;
        $hasPermissions = [];
        if ($accountId) {
            $isSuperAdmin = AccountLogic::isSuperAdmin($accountId);
        } elseif ($roleId) {
            $isSuperAdmin   = RoleLogic::isSuperAdmin($roleId);
            $hasPermissions = RolePermission::query()
                                            ->where(['role_id' => $roleId])
                                            ->pluck('permission_id')
                                            ->toArray();
        }

        $permissions = Permission::query()
                                 ->select(['id', 'name', 'code', 'pid', 'is_menu'])
                                 ->where(['status' => Status::Enable])
                                 ->orderBy('layer')
                                 ->orderBy('seq_id')
                                 ->orderBy('id')
                                 ->get();

        $permissions = $permissions->map(function ($item) use ($isSuperAdmin, $hasPermissions) {
            $item = $item->toArray();
            if ($isSuperAdmin || in_array($item['id'], $hasPermissions)) {
                $item['owned'] = true;
            } else {
                $item['owned'] = false;
            }

            return $item;
        })->toArray();

        return $this->handleData($permissions);
    }

    public function handleData($permissions, $onlyMenu = false, $childrenKey = 'children'): array
    {
        $data  = [];
        $refer = [];
        foreach ($permissions as $permission) {
            $refer[$permission['id']] = $permission;
        }
        foreach ($permissions as $permission) {
            if ($onlyMenu === true && !$permission['isMenu']) {
                continue;
            }
            $permission['hasSubMenu'] = false;
            if ($permission['pid'] == 0) {
                $i                        = count($data);
                $data[$i]                 = $permission;
                $refer[$permission['id']] = &$data[$i];
            } elseif (!isset($refer[$permission['pid']])) {
                continue;
            } else {
                $refer[$permission['pid']][$childrenKey]     ??= [];
                $i                                           = count($refer[$permission['pid']][$childrenKey]);
                $refer[$permission['pid']][$childrenKey][$i] = $permission;
                if ($permission['isMenu'] === true) {
                    $refer[$permission['pid']]['hasSubMenu'] = true;
                }
                $refer[$permission['id']] = &$refer[$permission['pid']][$childrenKey][$i];
            }
        }

        return $data;
    }

    public function getMenu($accountId): array
    {
        $isSuperAdmin = ($accountId == App::SUPER_ADMIN_ID);

        if (!$isSuperAdmin) {
            $roleIds = AccountRole::query()
                                  ->where(['user_id' => $accountId])
                                  ->pluck('role_id')
                                  ->toArray();
            // 是否拥有超级管理员角色
            if (in_array(App::SUPER_ADMIN_ID, $roleIds)) {
                $isSuperAdmin    = true;
                $rolePermissions = [];
            } else {
                $rolePermissions = RolePermission::query()
                                                 ->whereIn('role_id', $roleIds)
                                                 ->pluck('permission_id')
                                                 ->toArray();
            }
        } else {
            $rolePermissions = [];
        }

        $permissions = Permission::query()
                                 ->select(['id', 'name', 'code', 'icon', 'pid'])
                                 ->where(['is_menu' => 1, 'status' => Status::Enable])
                                 ->orderBy('layer')
                                 ->orderBy('seq_id')
                                 ->get();

        $menus = $permissions->map(
            function ($item) use ($isSuperAdmin, $rolePermissions) {
                $item = $item->toArray();
                if ($isSuperAdmin || in_array($item['id'], $rolePermissions)) {
                    return $item;
                } else {
                    return false;
                }
            }
        )->reject(
            function ($value) {
                return $value === false;
            }
        );

        return $this->handleData($menus->toArray());
    }
}