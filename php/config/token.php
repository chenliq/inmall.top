<?php

use app\service\Token;

return [
    'tokenHeaderKey' => 'token',
    'ttl' => env('token.ttl', 3600),
];
