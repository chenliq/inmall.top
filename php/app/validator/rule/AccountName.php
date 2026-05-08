<?php

namespace app\validator\rule;

use Respect\Validation\Rules\AbstractRule;

final class AccountName extends AbstractRule
{
    public function validate($input): bool
    {
        return (bool)preg_match('/^[a-z][a-z0-9]{1,15}/i', $input);
    }

}