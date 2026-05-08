<?php

namespace app\service;

use app\admin\logic\AccountLogic;
use app\enum\Status;
use GatewayWorker\Lib\Gateway;

/**
 * websocket 处理器
 */
class WSHandler
{
    /**
     * 处理消息
     *
     * @param $client_id
     * @param $message
     *
     * @return void
     */
    public static function handleMessage($client_id, $message): void
    {
        if ($message == 'ping') {
            Gateway::sendToCurrentClient('pong');
            return;
        } else {
            $is_json = json_validate($message);
            if (!$is_json) {
                return;
            }

            $data   = json_decode($message, true);
            $action = $data['action'] ?? null;
            if (!$action) {
                return;
            }

            // 获取当前客户端连接对应的用户ID (客户端建立链接后，必须先使用token绑定uid，实现用户认证，才能在后续实现消息的交互发送)
            [$result, $uid] = self::checkClientIdIsBound($client_id, $action);
            if (!$result) {
                Gateway::sendToCurrentClient('{"type":"error","msg":"not bind uid"}');
                Gateway::closeClient($client_id);
            }
            if (!$uid) {
                $uid = $data['uid'];
            }
        }
        if ($action == 'ping') {
            $json = Json::encode([
                'type'      => 'pong',
                'client_id' => $client_id,
            ]);
        } elseif ($action == '*') {
            $json = Json::encode([
                'type'      => '*',
                'uid'       => $uid,
                'client_id' => $client_id,
            ]);
        } elseif ($action == 'bindUid') {
            self::bindUid($client_id, $data['uid'], $data['token']);
            $json = Json::encode([
                'type'      => 'bindUid',
                'uid'       => $uid,
                'client_id' => $client_id,
            ]);
        } else {
            $json = null;
        }

        if ($json) {
            Gateway::sendToCurrentClient($json);
        }
    }

    /**
     * 验证用户ID是否已绑定
     * @param $client_id
     * @param $action
     *
     * @return array
     */
    public static function checkClientIdIsBound($client_id, $action): array
    {
        $uid = Gateway::getUidByClientId($client_id);
        if ($uid) {
            return [true, $uid];
        } elseif ($action == 'bindUid') {
            return [true, 0];
        } else {
            return [false, 0];
        }
    }

    /**
     * 绑定用户ID
     *
     * @param $client_id
     * @param $uid
     * @param $token
     *
     * @return bool
     */
    public static function bindUid($client_id, $uid, $tokenStr): bool
    {
        $token = new Token();
        $data  = $token->getData($uid, $tokenStr);
        if (!$data) {
            return false;
        }

        $accountLogic = new AccountLogic();
        // 判断用户是否存在或状态是否被禁用
        $account = $accountLogic->get($uid);

        if ($account === StatusCode::NotFound || $account->status == Status::Disable) {
            return false;
        }
        Gateway::bindUid($client_id, $uid);

        return true;
    }
}