<?php

namespace app\dto\admin;

use app\dto\DTO;

class Role extends DTO
{
    protected string $id = 'int';

    protected string $name = 'string';

    protected string $status = 'bool';

    protected array $createInput = [
        'name',
        'status',
    ];

    protected array $updateInput = [
        'name',
        'status',
    ];

    protected array $allotRolesInput = [
        'roleIds' => 'array',
    ];
}