<?php

namespace app\service;

class Str
{
    /**
     * 判断变量是否纯数字
     * @param $var
     *
     * @return bool
     */
    public static function isDigit($var): bool
    {
        if ((is_string($var) || is_int($var)) && ctype_digit((string)$var)) {
            return true;
        } else {
            return false;
        }
    }
    
    /**
     * 判断变量是否逗号分隔的纯数字
     * @param $var
     *
     * @return bool
     */
    public static function isCommaSeparatedDigit($var): bool
    {
        return (bool)preg_match('/^\d+(?:\,\d+)?$/', $var);
    }
    
}