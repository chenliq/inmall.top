<?php

namespace app\dto\admin;

use app\dto\DTO;

class Index extends DTO
{
    protected string $id    = 'int';
    protected string $user  = 'string';
    protected string $pass  = 'string';
    protected string $name  = 'string';
    protected string $nick  = 'string';
    protected string $iat   = 'int';
    protected string $exp   = 'int';
    protected string $token = 'string';

    protected array|bool $auto_trim = [
        'user',
        'name',
        'nick',
    ];

    protected array $loginInput = [
        'user',
        'pass',
    ];

    protected array $loginOutput = [
        'id',
        'name',
        'nick',
        'iat',
        'exp',
        'token',
    ];

}