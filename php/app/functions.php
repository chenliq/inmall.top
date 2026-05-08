<?php

if (!function_exists('plugin_path')) {
    function plugin_path(string $path = ''): string
    {
        return path_combine(BASE_PATH . DIRECTORY_SEPARATOR . 'plugin', $path);
    }
}

if (!function_exists('getRouteMethods')) {
    function getRouteMethods($uri): array
    {
        foreach (\Webman\Route::getRoutes() as $route) {
            $path = $route->getPath();
            if ($uri === $path || preg_match($path, $uri)) {
                return $route->getMethods();
            }
        }

        return [];
    }
}

function isDigit($var): bool
{
    return is_int($var) || (is_string($var) && ctype_digit($var));
}

function arrayToObject($arr): object
{
    return json_decode(json_encode($arr));
}

function getClassBaseName($class): string
{
    if (is_object($class)) {
        $class = get_class($class);
    }

    if (str_contains($class, '\\')) {
        return substr($class, strrpos($class, '\\') + 1);
    } else {
        return $class;
    }
}

function isOptionalValue($value): bool
{
    return is_null($value) || ($value === '');
}

/**
 * 文件是否有 BOM 头
 *
 * @param $file
 *
 * @return bool
 */
function hasBOM($file): bool
{
    $content = file_get_contents($file);
    $bom     = substr($content, 0, 3);
    return (bin2hex($bom) === 'efbbbf');
}
