<?php

return [
    // 密码安全等级: 0 - simple, >= 1 对应的级别
    'passwordLevel' => 0,

    'secret' => env('security.secret', 'TK66dsYoCp8mPKqwVyRBMlwZ0lnsUUph'),
    'password_global_salt' => env('security.password_global_salt', 'TK66dsYoCp8mPKqwVyRBMlwZ0lnsUUph'),
];