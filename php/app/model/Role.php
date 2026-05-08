<?php

namespace app\model;

use app\enum\Status;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Role 模型
 *
 * @package app\model
 *
 * @property bool   id
 * @property string name   角色名
 * @property bool   status 状态
 */
class Role extends Base
{
    public $timestamps = false;

    public function permissions(): \Illuminate\Database\Eloquent\Relations\belongsToMany
    {
        return $this->belongsToMany(Permission::class, 'admin_role_permissions', 'role_id', 'permission_id');
    }

    public function rolePermissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RolePermission::class, 'role_id', 'id')
                    ->select(['role_id', 'permission_id']);
    }
}
