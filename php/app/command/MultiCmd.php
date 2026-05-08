<?php

namespace app\command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'MultiCmd',
    description: '测试多个子命令',
)]
class MultiCmd extends Command
{
    /**
     * @return void
     */
    protected function configure(): void
    {
        $this->addArgument('subCmd', InputArgument::OPTIONAL, '执行的动作方法', 'exec');
    }

    /**
     * @param  InputInterface   $input
     * @param  OutputInterface  $output
     *
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $subCmd = $input->getArgument('subCmd');
        //$output->writeln('sub command:' . $subCmd);
        if (method_exists($this, $subCmd)) {
            $result = call_user_func_array([$this, $subCmd], [$input, $output]);
            return $result ?? Command::SUCCESS;
        }
        return Command::SUCCESS;
    }

    protected function cmd1(InputInterface $input, OutputInterface $output)
    {
        $output->writeln('cmd1 called');
    }

    protected function cmd2(InputInterface $input, OutputInterface $output)
    {
        $output->writeln('cmd2 called');
    }
}