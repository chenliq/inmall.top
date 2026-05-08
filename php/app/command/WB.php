<?php

namespace app\command;

use Akbv\PhpSkype\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'wb',
    description: 'wb',
)]
class WB extends MultiCmd
{

    /**
     * @return void
     */
    protected function configure(): void
    {
        parent::configure();
        $this->addOption(
            'message',
            'm',
            InputOption::VALUE_OPTIONAL,
            '消息内容',
            'ss'
        );
    }

    protected function analyse(InputInterface $input, OutputInterface $output): void
    {
        $str   = file_get_contents(__DIR__ . '/wb.txt');
        $data  = explode("\n", $str);
        $words = [];
        $codes = [];
        foreach ($data as $datum) {
            if (empty($datum)) {
                continue;
            }
            $datum    = explode("\t", $datum);
            $datum[0] = trim($datum[0]);
            if (isset($codes[$datum[0]])) {
                $codes[$datum[0]]++;
            } else {
                $codes[$datum[0]] = 1;
            }
            if (isset($datum[1])) {
                $words[$datum[1]] = $datum[0];
            }
        }

        $repeatedCodes = array_filter($codes, function ($val) {
            return $val > 1;
        });
        dump($repeatedCodes);
        dump($words);
    }
}