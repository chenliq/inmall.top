<?php

namespace app\validator\admin;

use app\validator\Validator;

class Account extends Validator
{
    protected array $rules = [
        'id'              => 'digit',
        'ids'             => ['arrayType', 'notEmpty'],
        'name'            => ['notOptional', 'AccountName'],
        'nick'            => 'length:1,16',
        'mobile'          => 'number',
        'status'          => 'boolType',
        'oldPassword'     => 'password',
        'password'        => 'password',
        'confirmPassword' => 'equalTo:password',
        'roleIds'         => ['arrayType', 'notEmpty'],
    ];

    protected array $names = [
        'name' => 'accountName',
    ];

    protected array $scenes = [
        'create'           => ['name', 'nick', 'mobile', 'status', 'password', 'confirmPassword'],
        'update'           => ['nick', 'mobile', 'status'],
        'changePassword'   => ['id', 'password', 'confirmPassword',],
        'changeMyPassword' => ['oldPassword', 'password', 'confirmPassword',],
        'batchDelete'      => ['ids'],
        'allotRoles'       => ['roleIds'],
    ];
}
