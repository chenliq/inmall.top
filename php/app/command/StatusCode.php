<?php

namespace app\command;

use app\enum\task\Status;
use app\enum\traits\Base;
use app\service\StatusCode as StatusCodeService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'statusCode',
    description: 'Http响应类处理脚本',
)]
class StatusCode extends MultiCmd
{

    /**
     * @return void
     */
    protected function configure(): void
    {
        parent::configure();
    }

    protected function dump(InputInterface $input, OutputInterface $output): int
    {
        $file    = app_path('service/StatusCode.php');
        $pattern = '~(// generate start)([\s\S]*?)(    // generate end)~';
        $code    = file_get_contents($file);

        $replace = "\\1\n    public const array CONSTANTS = " . StatusCodeService::dumpFlipConstants() . ";\n\\3";

        $code = preg_replace($pattern, $replace, $code);
        //dd($code);
        file_put_contents($file, $code);
        return self::SUCCESS;
    }

}
