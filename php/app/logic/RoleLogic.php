<?php

namespace app\logic;

use app\enum\App;
use app\model\AccountRole;
use app\model\Permission as Permission;
use app\model\Role;
use app\model\RolePermission;
use app\service\StatusCode;
use support\Db;

class RoleLogic extends Base
{

    public function save(array $data, string|int $id = 0, bool $isCreate = false): array|int
    {
        $name   = $data['name'] ?? '';
        $status = $data['status'] ?? 0;

        if ($isCreate) {
            $where = [
                'name' => $name,
            ];
        } else {
            $where = [
                'name' => $name,
                ['id', '<>', $id],
            ];
        }
        $exists = Role::query()->where($where)->first();
        if ($exists) {
            return StatusCode::RoleNameAlreadyExist;
        }

        // 新增
        if ($isCreate) {
            $role = new Role();
        } else {
            $role = Role::find($id);
        }

        $role->name   = $name;
        $role->status = $status;
        $role->save();

        return ['id' => $role->id];
    }

    public function delete($ids): int
    {
        Db::beginTransaction();
        if (isDigit($ids)) {
            $result = Role::query()
                          ->where(['id' => $ids])
                          ->delete();
            // 删除账号关联角色
            if ($result) {
                $result = AccountRole::query()->where(['role_id' => $ids])->delete();
            }
        } elseif (is_array($ids)) {
            $result = Role::query()
                          ->whereIn('id', $ids)
                          ->delete();
            if ($result) {
                $result = AccountRole::query()->whereIn('role_id', $ids)->delete();
            }
        } else {
            $result = false;
        }

        if ($result) {
            Db::commit();
        } else {
            Db::rollback();
        }

        if ($result) {
            return StatusCode::Success;
        } elseif ($result === 0) {
            return StatusCode::DeleteAccountsIsNotExist;
        } else {
            return StatusCode::DeleteFailed;
        }
    }

    public function getPermissions($id): array|int
    {
        $role = Role::find($id);
        if (!$role) {
            return StatusCode::DataNotFound;
        }

        $permissionLogic = new PermissionLogic();

        return $permissionLogic->getList(roleId: $role->id);
    }

    public function allotPermissions($id, $permissionIds)
    {
        $role = $this->get($id);
        if (!$role) {
            return StatusCode::DataNotFound;
        }

        $permissions = Permission::query()
                                 ->whereIn('id', $permissionIds)
                                 ->get()
                                 ->pluck('id')
                                 ->toArray();

        $diff = array_diff($permissionIds, $permissions);
        if ($diff) {
            return StatusCode::PermissionIdsIsNotExist;
        }

        $rolePermissions = RolePermission::query()
                                         ->where(['role_id' => $id])
                                         ->pluck('permission_id')
                                         ->toArray();

        $newPermissions = array_diff($permissionIds, $rolePermissions);
        $delPermissions = array_diff($rolePermissions, $permissionIds);

        Db::beginTransaction();
        $result = true;

        foreach ($newPermissions as $permissionId) {
            $rolePermission                = new RolePermission();
            $rolePermission->role_id       = $id;
            $rolePermission->permission_id = $permissionId;

            $result = $rolePermission->save();
            if (!$result) {
                break;
            }
        }

        if ($delPermissions && $result) {
            $result = RolePermission::query()
                                    ->where(['role_id' => $id])
                                    ->whereIn('permission_id', $delPermissions)
                                    ->delete();
            if ($result === 0) {
                $result = true;
            }
        }

        if ($result) {
            Db::commit();
        } else {
            Db::rollback();
        }
    }

    public static function isSuperAdmin($id): bool
    {
        return ($id == App::SUPER_ADMIN_ID);
    }

}