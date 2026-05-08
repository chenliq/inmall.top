<?php

namespace app\validator\admin;

use app\validator\Validator;

class GoodsCategory extends Validator
{
    protected array $rules = [
        'pid'         => 'digit',
        'layer'         => 'digit',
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
