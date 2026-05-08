<?php

namespace app\service;

use DateTimeZone;

class DateTime
{
    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    public static function nowWithMicroSecond(): string
    {
        return new \DateTime()->format('Y-m-d H:i:s.u');
    }

    public static function nowWithMilliSecond(): string
    {
        return new \DateTime()->format('Y-m-d H:i:s.v');
    }
    
    /**
     * 时间戳格式转日期时间格式
     * timestamp to datetime
     *
     * @param ?int    $timestamp
     * @param ?string $timezone
     * @param string  $format
     *
     * @return string
     */
    public static function get(?int $timestamp = null, ?string $timezone = null, string $format = 'Y-m-d H:i:s'): string
    {
        if ($timezone) {
            $dt = new \DateTime('@' . $timestamp);
            $dt->setTimeZone(new DateTimeZone($timezone));
            return $dt->format($format);
        } else {
            return date($format, $timestamp);
        }
    }

    public static function tsWithMicroSecond(): string
    {
        return new \DateTime()->format('Uu');
    }

    /**
     * 获取几天后指定时间要经过的秒数
     *
     * @param $time
     * @param  int  $days
     * @param  bool  $return_diff_seconds 返回相差的秒数（默认）
     *
     * @return int
     *
     * @example
     * DateTime::afterDaysAt('10:20', 2); 两天后的10点20分整, 今天是10号，12点，则返回12号10:20:00
     * DateTime::afterDaysAt('10:20:30', 2); 两天后的10点20分30秒整，今天是10号，12点，则返回12号10:20:30
     *
     */
    public static function afterDaysAt($time, int $days = 1, bool $return_diff_seconds = true): int
    {
        $timestamp = strtotime("+$days days $time");

        if ($return_diff_seconds) {
            return $timestamp - time();
        } else {
            return $timestamp;
        }
    }

    /**
     * 获取几天后指定时间要经过的秒数
     *
     * @param $time
     * @param  int  $hours
     * @param  bool  $return_diff_seconds
     *
     * @return int
     *
     * @example
     *   DateTime::afterHoursAt('10', 2);
     *   DateTime::afterHoursAt('10:20', 2);
     */
    public static function afterHoursAt($time, int $hours = 1, bool $return_diff_seconds = true): int
    {
        $timestamp = strtotime('+'. $hours . ' hours');
        $datetime = date('Y-m-d H:', $timestamp) . $time;
        $timestamp = strtotime($datetime);

        if ($return_diff_seconds) {
            return $timestamp - time();
        } else {
            return $timestamp;
        }
    }

    /**
     * 秒数格式化成 *小时*分*秒 的格式
     * @param $seconds
     *
     * @return string
     */
    public static function formatSeconds($seconds): string
    {
        $str = '';
        $hours = floor($seconds/3600);
        if ($hours > 0) {
            $str .= $hours . '小时';
            $seconds -= ($hours * 3600);
        }

        $minutes = floor($seconds/60);
        if ($minutes > 0) {
            $str .= $minutes . '分';
            $seconds -= ($minutes * 60);
        }

        $str .= $seconds . '秒';

        return $str;
    }
}