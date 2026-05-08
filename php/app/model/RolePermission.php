<?php

namespace app\model;

/**
 * RolePermission 模型
 *
 * @package app\model
 *
 * @property bool id
 * @property bool role_id       角色ID
 * @property bool roleId        角色ID
 * @property bool permission_id 权限ID
 * @property bool permissionId  权限ID
 */
class RolePermission extends Base
{
    public $timestamps = false;
}
