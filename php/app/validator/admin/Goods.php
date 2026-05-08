<?php

namespace app\validator\admin;

use app\validator\Validator;

class Goods extends Validator
{
    protected array $rules = [
        'id'          => 'digit',
        'title'       => ['notOptional'],
        'image'       => ['optional', 'stringType'],
        'status'      => 'digit',
        'costPrice'   => 'decimal',
        'marketPrice' => 'decimal',
        'price'       => 'decimal',
        'stock'       => 'digit',
        'alarmStock'  => 'digit',
        'categoryId'  => 'digit',
        'merchantId'  => 'digit',
        'brandId'     => 'digit',
    ];

    protected array $names = [
    ];

    protected array $scenes = [
        'create' => [
            'title',
            'image',
            'status',
            'costPrice',
            'marketPrice',
            'price',
            'stock',
            'alarmStock',
            'categoryId',
            'merchantId',
            'brandId',
        ],

        'update' => [
            'id',
            'title',
            'image',
            'status',
            'costPrice',
            'marketPrice',
            'price',
            'stock',
            'alarmStock',
            'categoryId',
            'merchantId',
            'brandId',
        ],

        'batchDelete' => ['ids'],
    ];
}
