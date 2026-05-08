<?php

namespace plugin\webman\gateway;

use app\service\Json;
use app\service\WSHandler;
use GatewayWorker\Lib\Gateway;

class Events
{
    public static function onWorkerStart($worker)
    {

    }

    public static function onConnect($client_id)
    {

    }

    public static function onWebSocketConnect($client_id, $data)
    {
        dump($client_id, $data);
    }

    public static function onMessage($client_id, $message): void
    {
        WSHandler::handleMessage($client_id, $message);
    }

    public static function onClose($client_id)
    {

    }

}
