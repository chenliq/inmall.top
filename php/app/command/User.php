<?php

namespace app\command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use app\services\User as UserService;

#[AsCommand(
    name       : 'User',
    description: '管理员账号相关工具',
)]
class User extends MultiCmd
{
    public static string $defaultName = 'User';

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

    protected function resetPwd(InputInterface $input, OutputInterface $output)
    {
        $username = $input->getOption('username');
        $password = $input->getOption('password');

        $userService = new UserService();
        [$result, $message] = $userService->resetPwd($username, $password);

        $output->writeln($password);
        $output->writeln($result ? '重置密码成功' : $message);
    }

    protected function reCache(InputInterface $input, OutputInterface $output)
    {
        $username = $input->getOption('username');

        $adminUserService = new UserService();
        [$result, $message] = $adminUserService->cache($username);

        $output->writeln($result ? '重置缓存成功' : $message);
    }
}
