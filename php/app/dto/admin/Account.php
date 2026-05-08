<?php

namespace app\dto\admin;

use app\dto\DTO;

class Account extends DTO
{
    protected string $id = 'int';

    protected string $ids = 'array';

    protected string $name = 'string';

    protected string $nick = 'string';

    protected string $deptId = 'int';

    protected string $mobile = 'int';

    protected string $status = 'bool';

    protected string $password = 'string';

    protected string $confirmPassword = 'string';

    protected string $oldPassword = 'string';

    protected string $otpKey = 'string';

    protected array $createInput = [
        'name',
        'nick',
        'deptId',
        'mobile',
        '?status',
        'password',
        'confirmPassword',
    ];

    protected array $updateInput = [
        'nick',
        'deptId',
        'mobile',
        '?status',
    ];

    protected array $changePasswordInput = [
        '?id',
        '?oldPassword',
        'password',
        'confirmPassword',
    ];

    protected array $deleteInput = [
        '?ids',
    ];

    protected array $allotRolesInput = [
        'roleIds' => 'array',
    ];
}