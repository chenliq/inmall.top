<?php

return [
    'accountName'     => '账号名',
    'oldPassword'     => '旧密码',
    'confirmPassword' => '确认密码',
    'password'        => '密码',
    'status'          => '状态',
    'mobile'          => '手机号',

    '{{name}} must validate against {{regex}}' => '{{name}} 不符合验证规则',
    'AccountName is invalid'                   => '{{name}} 必须是字母开头，且至少2个字符，至多15个字符',
    '{{name}} must equal {{compareTo}}'        => '{{name}} 必须等于 {{compareTo}}',
    '{{name}} must be in {{haystack}}'         => '{{name}} 只能包含 {{haystack}}',
    'password is invalid'                      => (function () {
        $level = config('security.passwordLevel');
        $len   = 6;
        if ($level > 1) {
            $len += (($level - 1) * 2);
        }

        $str = '密码格式错误，长度至少' . $len . '位';

        $str .= match ($level) {
            0 => '',
            default => '；且至少包含“大小写字母、数字、符号（含汉字）”中的' . ($level + 1) . '种或以上',
        };

        return $str;
    })(),
];