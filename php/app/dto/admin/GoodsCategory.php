<?php

namespace app\dto\admin;

use app\dto\DTO;

class GoodsCategory extends DTO
{
    protected string $id = 'int';

    protected string $pid = 'string';

    protected string $layer = 'string';

    protected string $name = 'string';

    protected string $image = 'string';

    protected string $status = 'bool';

    protected array $createInput = [
        'pid',
        'layer',
        'name',
        'image',
        'status',
    ];

    protected array $updateInput = [
        'pid',
        'layer',
        'name',
        'image',
        'status',
    ];

}