<?php

namespace app\service;

class Json
{
    public static function encode($array, $flags = 0): bool|string
    {
        $flags = $flags | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES |
                 JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION;

        return json_encode($array, $flags);
    }

    public static function decode($json, $assoc = false)
    {
        if ($assoc) {
            $flags = JSON_OBJECT_AS_ARRAY;
        } else {
            $flags = 0;
        }

        return json_decode($json, $assoc, 512, $flags);
    }
}
