<?php

namespace app\validator\admin;

use app\validator\Validator;

class Brand extends Validator
{
    protected array $rules = [
        'id'         => 'digit',
        'name'       => ['notOptional'],
        'status'     => 'digit',
        'merchantId' => 'digit',
    ];

    protected array $names = [
        'name' => 'roleName',
    ];

    protected array $scenes = [
        'create'      => ['name', 'status', 'merchantId'],
        'update'      => ['id', 'name', 'status', 'merchantId'],
        'batchDelete' => ['ids'],
    ];
}
