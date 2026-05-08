<?php

namespace app\validator\exception;

use Respect\Validation\Exceptions\ValidationException;

final class PasswordException extends ValidationException
{
    protected $defaultTemplates = [
        self::MODE_DEFAULT  => [
            self::STANDARD => 'password is invalid',
        ],
        self::MODE_NEGATIVE => [
            self::STANDARD => 'password is invalid',
        ],
    ];
}