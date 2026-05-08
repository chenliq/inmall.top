<?php

namespace app\validator\admin;

use app\validator\Validator;

class Merchant extends Validator
{
    protected array $rules = [
        'id'     => 'digit',
        'name'   => ['notOptional'],
        'status' => 'digit',
    ];

    protected array $names = [
        'name' => 'roleName',
    ];

    protected array $scenes = [
        'create'      => ['name', 'status'],
        'update'      => ['id', 'name', 'status'],
        'batchDelete' => ['ids'],
    ];
}
