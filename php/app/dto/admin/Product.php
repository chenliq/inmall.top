<?php

namespace app\dto\admin;

use app\dto\DTO;

class Product extends DTO
{
    protected string $id = 'int';

    protected string $name = 'string';

    protected string $code = 'string';

    protected string $status = 'int';

    protected string $seqId = 'int';

    protected string $director = 'int';

    protected string $projectId = 'int';

    protected array $createInput = [
        'name',
        'code',
        'status',
        'seqId',
        'director',
        'projectId',
    ];

    protected array $updateInput = [
        'id',
        'name',
        'code',
        'status',
        'seqId',
        'director',
        'projectId',
    ];
}