<?php

namespace app\validator\rule;

use Respect\Validation\Rules\AbstractRule;

final class Password extends AbstractRule
{
    public function validate($input): bool
    {
        $level = config('security.passwordLevel');

        // 不同的安全等级，使用不同的验证方法
        return match ($level) {
            0       => $this->simple($input),
            default => $this->securityLevel($input, $level),
        };
    }

    protected function simple($input): bool
    {
        return mb_strlen($input) >= 6;
    }

    protected function securityLevel($input, $level): bool
    {
        $validateResults = [
            'upper'  => 0,
            'lower'  => 0,
            'digit'  => 0,
            'symbol' => 0,
        ];
        if (preg_match('/[a-z]+/', $input)) {
            $validateResults['lower'] = 1;
        }
        if (preg_match('/[A-Z]+/', $input)) {
            $validateResults['lower'] = 1;
        }
        if (preg_match('/[0-9]+/', $input)) {
            $validateResults['digit'] = 1;
        }
        if (preg_match('/[\x20-\x2f\x5b-\x60\x7b-\x7e\x{4e00}-\x{9fa5}]+/u', $input)) {
            $validateResults['symbol'] = 1;
        }

        $len = 6;
        if ($level > 1) {
            $len += (($level - 1) * 2);
        }

        $count = array_sum($validateResults);

        return mb_strlen($input) >= $len && $count > $level;
    }

}