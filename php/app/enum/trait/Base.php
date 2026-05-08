<?php

namespace app\enum\trait;

trait Base
{

    /**
     * 枚举列表
     *
     * @return array
     */
    public static function toEnums(): array
    {
        return defined('static::ENUMS') ? static::ENUMS : [];
    }

    /**
     * 枚举值映射名称
     *
     * @return array
     */
    public static function toList(): array
    {
        return defined('static::LIST') ? static::LIST : [];
    }

    /**
     * 下拉框
     *
     * @return array
     */
    public static function toSelect(): array
    {
        return defined('static::TO_SELECT_MAP') ? static::TO_SELECT_MAP : [];
    }

    public static function getNameByValue($value): ?string
    {
        $enum = array_search($value, static::toEnums());

        return $enum !== false ? $enum : null;
    }

    public static function getNameByText($text): ?string
    {
        $textMap = static::toSelect();
        if (!$textMap) {
            return null;
        }
        $name = array_search($text, $textMap);
        return $name !== false ? $name : null;
    }

    public static function getValueByText($text): ?string
    {
        $textMap = static::toList();
        if (!$textMap) {
            return null;
        }
        $value = array_search($text, $textMap);
        return $value !== false ? $value : null;
    }
}
