<?php

namespace app\validator\admin;

use app\validator\Validator;

class Role extends Validator
{
    protected array $rules = [
        'id'            => 'digit',
        'ids'           => ['arrayType', 'notEmpty'],
        'name'          => ['notOptional'],
        'status'        => 'boolType',
        'permissionIds' => ['arrayType', 'notEmpty'],
    ];

    protected array $names = [
        'name' => 'roleName',
    ];

    protected array $scenes = [
        'create'           => ['name', 'status'],
        'update'           => ['name', 'status'],
        'batchDelete'      => ['ids'],
        'allotPermissions' => ['permissionIds'],
    ];
}
