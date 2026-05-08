<?php

namespace app\dto\admin;

use app\dto\DTO;

class Project extends DTO
{
    protected string $id = 'int';

    protected string $name = 'string';

    protected string $code = 'string';

    protected string $status = 'int';

    protected string $seqId = 'int';

    protected string $director = 'int';

    protected string $accountId = 'int';

    protected string $accountIds = '[]int';

    protected array $createInput = [
        'name',
        'code',
        'status',
        'seqId',
        'director',
    ];

    protected array $updateInput = [
        'id',
        'name',
        'code',
        'status',
        'seqId',
        'director',
    ];

    protected array $allotAccountInput = [
        'id',
        'accountIds',
    ];

    protected array $setDirectorInput = [
        'id',
        'accountId',
    ];
}