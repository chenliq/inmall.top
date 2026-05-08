<?php

use Webman\GatewayWorker\Gateway;
use Webman\GatewayWorker\BusinessWorker;
use Webman\GatewayWorker\Register;

return [
    'gateway'  => [
        'handler'     => Gateway::class,
        'listen'      => env('gateway.listen'),
        'count'       => 2,
        'reloadable'  => false,
        'constructor' => [
            'config' => [
                'lanIp'                 => '127.0.0.1',
                'startPort'             => 2400,
                'pingInterval'          => 55,
                'pingNotResponseLimit ' => 1,
                'pingData'              => 'ping',
                'registerAddress'       => env('gateway.registerAddress'),
                'onConnect'       => function () {
                },
            ],
        ],
    ],
    'worker'   => [
        'handler'     => BusinessWorker::class,
        'count'       => cpu_count(),
        'constructor' => [
            'config' => [
                'eventHandler'    => plugin\webman\gateway\Events::class,
                'name'            => 'BusinessWorker',
                'registerAddress' => env('gateway.registerAddress'),
            ],
        ],
    ],
    'register' => [
        'handler'     => Register::class,
        'listen'      => 'text://' . env('gateway.registerAddress'),
        'count'       => 1, // Must be 1
        'reloadable'  => false,
        'constructor' => [],
    ],
];
