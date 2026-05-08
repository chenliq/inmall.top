<?php

namespace app\validator\exception;

use Respect\Validation\Exceptions\ValidationException;

final class AccountNameException extends ValidationException
{
    protected $defaultTemplates = [
        self::MODE_DEFAULT  => [
            self::STANDARD => 'AccountName is invalid',
        ],
        self::MODE_NEGATIVE => [
            self::STANDARD => 'AccountName is invalid',
        ],
    ];
}