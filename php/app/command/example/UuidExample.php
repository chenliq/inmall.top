<?php

namespace app\command\example;

use app\command\MultiCmd;
use app\enum\task\Status;
use Symfony\Component\Console\Attribute\AsCommand;
use \Ramsey\Uuid\Uuid;

#[AsCommand(
    name       : 'uuid',
    description: '枚举处理脚本',
)]
class UuidExample extends MultiCmd
{

    protected function demo()
    {
        dump(Uuid::uuid4()->toString());

        $v7 = Uuid::uuid7();
        dump($v7->toString());
        dump($v7->getFields()->getVersion());
        dump($v7->getDateTime()->format('Y-m-d H:i:s.u'));
        dump(Uuid::uuid8("\x00\x11\x22\x33\x44\x55\x66\x77\x88\x99\xaa\xbb\xcc\xdd\xee\xff"));
    }
}