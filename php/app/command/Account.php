<?php

namespace app\command;

use app\logic\AccountLogic;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'AdminAccount',
    description: '管理员账号相关工具',
    aliases    : ['aa'],
    hidden     : false
)]
class Account extends MultiCmd
{

    protected function configure(): void
    {
        parent::configure();
        $this->addOption(
            'username',
            'u',
            InputOption::VALUE_OPTIONAL,
            '用户名',
            ''
        );
        $this->addOption(
            'password',
            'p',
            InputOption::VALUE_OPTIONAL,
            '密码',
            ''
        );
    }

    protected function resetPwd(InputInterface $input, OutputInterface $output): int
    {
        $username = $input->getOption('username');
        $password = $input->getOption('password');

        $accountService = new AccountLogic();
        [$result, $message] = $accountService->resetPwd($username, $password);

        if ($result === StatusCode::SUCCESS) {
            $output->write('密码：');
            $output->writeln($message);
            $output->writeln('重置密码成功');
            $output->writeln('Account:ResetPwd');
        } else {
            $output->writeln($message);
        }

        return self::SUCCESS;
    }

    protected function reCache(InputInterface $input, OutputInterface $output): void
    {
        $username = $input->getOption('username');

        $accountService = new AccountLogic();
        [$result, $message] = $accountService->cache($username);

        $output->writeln($result ? '重置缓存成功' : $message);
    }
}
