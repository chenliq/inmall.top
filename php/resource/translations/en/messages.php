<?php

$messages = [
    'Success' => '成功',
];

$messages = \app\service\Lang::mergeAllToMesages($messages);

return $messages;