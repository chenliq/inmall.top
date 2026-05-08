<?php

namespace app\process\crond;

use Workerman\Crontab\Crontab;

class Lite
{
    public function onWorkerStart(): void
    {
        return ;
        // 每5秒执行一次
        new Crontab('*/5 * * * * *', function () {
            echo date('Y-m-d H:i:s') . "\n";
        });

        // 每分钟执行一次
        new Crontab('0 */1 * * * *', function () {
            echo date('Y-m-d H:i:s') . "\n";
        });

        // 每5分钟执行一次
        new Crontab('0 */5 * * * *', function () {
            echo date('Y-m-d H:i:s') . "\n";
        });

    }
}