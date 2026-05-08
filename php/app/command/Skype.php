<?php

namespace app\command;

use Akbv\PhpSkype\Connection;
use support\App;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'skype',
    description: 'skype',
)]
class Skype extends MultiCmd
{

    protected ?Connection $connection;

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
            ''
        );
        $this->addOption(
            'user',
            'u',
            InputOption::VALUE_OPTIONAL,
            '用户',
            'liwei'
        );

    }

    public function initialize(InputInterface $input, OutputInterface $output)
    {
        //dump(env('skype.user'), env('skype.pass'));
        try {
            $this->connection = new Connection(env('skype.user'), env('skype.pass'), runtime_path() . '/skype/session');
        } catch (\Exception $e) {
            dump($e->getMessage());
            dd($e->getTraceAsString());
        }
    }

    protected function sendMessage(InputInterface $input, OutputInterface $output): void
    {
        $id  = 'live:.cid.7d1f4af8decaf60';
        $str = '你有一个新的任务
BUG #1234 某某功能会报错 \' 。
● 2024-12-26 20:17:25, 由 张三 创建。';
        exec('/usr/bin/pipx run ' . base_path() . '/bin/skype.py ' . $id . ' \'\'\'' . $str . '\'\'\'');
        //$msg = $input->getOption('message');
        //if (!$msg) {
        //    $msg = 'test';
        //}
        //
        //$chat = $this->connection->chat('8:live:.cid.7d1f4af8decaf60');
        //
        //$message = $chat->sendMessage($msg);
        //dump($message);
    }

    protected function contacts()
    {
        try {
            $this->connection = new Connection(env('skype.user'), env('skype.pass'), runtime_path() . '/skype/session');
            $contacts         = $this->connection->fetchContacts();
            dump($contacts);
        } catch (\Exception $e) {
            dump(__LINE__, $e->getMessage());
            dd($e->getTraceAsString());
        }
    }

    protected function search(InputInterface $input, OutputInterface $output)
    {
        $user     = $input->getOption('user');
        $contacts = $this->connection->fetchContacts();
        foreach ($contacts as $contact) {
            if (str_contains($contact->getDisplayName(), $user)) {
                dump($contact);
            }
        }
        //$result = $this->connection->searchSkypeUsers($user);
        //dump($result);
    }
}