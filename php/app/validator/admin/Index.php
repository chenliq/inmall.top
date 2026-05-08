<?php

namespace app\validator\admin;

use app\validator\Validator;

class Index extends Validator
{

    protected array $rules = [
        'user' => 'regex:/^[a-z][a-z0-9]{1,15}/i',
        'pass' => 'length:1,16',
    ];

    protected array $scenes = [
        'login' => ['user', 'pass',],
    ];
}