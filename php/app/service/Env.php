<?php

namespace app\service;

class Env
{
    /**
     * 环境变量数据
     * @var array
     */
    protected static array $data = [];

    /**
     * 读取环境变量定义文件
     * @access public
     *
     * @param  string  $file  环境变量定义文件
     *
     * @return void
     */
    public static function load(string $file): void
    {
        if (!is_file($file)) {
            return;
        }
        $env = parse_ini_file($file, true);
        self::set($env);
    }

    /**
     * 获取环境变量值
     * @access public
     *
     * @param  string|null  $name  环境变量名
     * @param  mixed|null  $default  默认值
     */
    public static function get(string $name = null, mixed $default = null)
    {
        if ($name == null) {
            return self::$data;
        }
        if (str_contains($name, '.')) {
            $keys = explode('.', $name);
            return self::$data[$keys[0]][$keys[1]] ?? $default;
        } else {
            return self::$data[$name] ?? $default;
        }
    }

    /**
     * 设置环境变量值
     * @access public
     *
     * @param  array|string  $env  环境变量
     * @param  mixed|null  $value  值
     *
     * @return void
     */
    public static function set(array|string $env, mixed $value = null): void
    {
        if (is_array($env)) {
            foreach ($env as $key => $val) {
                self::$data[$key] = $val;
            }
        } else {
            $name              = strtoupper(str_replace('.', '_', $env));
            self::$data[$name] = $value;
        }
    }
}