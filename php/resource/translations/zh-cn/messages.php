<?php

$messages = [
    'Success' => '成功',
    'Unknown' => '未知错误',
    'AdminTitle' => '管理后台',
];

$messages = \app\service\Lang::mergeAllToMesages($messages);

return $messages;