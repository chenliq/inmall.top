<?php

namespace app\service;

use support\Translation;

class Lang
{
    public static function mergeAllToMesages($messages = [])
    {
        $locale   = config('translation.locale');
        foreach (glob(base_path() . '/resource/translations/' . $locale . '/messages/*.php') as $filename) {
            if (!is_file($filename) || str_ends_with($filename, 'messages.php')) {
                continue;
            }
            $messages = array_merge($messages, include $filename);
        }
        return $messages;
    }

    public static function get()
    {

    }
}