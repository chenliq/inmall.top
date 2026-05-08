<?php

namespace app\enum;

use app\enum\trait\Base;

/**
 * 状态
 */
class Status
{
    use Base;

    public const int Enable = 1;

    public const int Disable = 0;

    public const array ENUMS = [
        'Enable'  => 1,
        'Disable' => 0,
    ];

    public const array VALUE_MAP = [
        1 => 'Enable',
        0 => 'Disable',
    ];

    public const array LIST      = [
        1 => '启用',
        0 => '禁用',
    ];

    public const array TO_SELECT_MAP = [
        'Enable'  => '启用',
        'Disable' => '禁用',
    ];
    // generate end

}