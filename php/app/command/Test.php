<?php

namespace app\command;

use app\enum\task\Status;
use app\service\DateTime;
use Exception;
use Nette\Utils\Random;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\{InputInterface, InputOption,};
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use app\service\StatusCode;
use Respect\Validation\Validator as v;

#[AsCommand(
    name       : 'test',
    description: '测试脚本',
)]
class Test extends MultiCmd
{

    /**中国海战
     *
     * @return void
     */
    protected function configure(): void
    {
        parent::configure();
        $this->addOption(
            'u',
            'u',
            InputOption::VALUE_OPTIONAL,
            'aa',
            'aaaa'
        );
    }

    /**
     * @throws Exception
     */
    protected function exec(InputInterface $input, OutputInterface $output): int
    {
        //dd(bin2hex(file_get_contents(base_path() . '/test.php')));
        //$aes = config('app.aes');
        //$method = $aes['method'];
        //$key = $aes['key'] . $token;
        //$iv = $aes['iv'];
        ////$iv  = hex2bin('ba4fea0eaf3617761627cb11b489bffd');
        //$tag = null;
        //$encrypted = openssl_encrypt($id, $method, $key, OPENSSL_RAW_DATA, $iv, $tag);
        //echo "tag: " . bin2hex($tag) . "<br>" . PHP_EOL;
        //$decryptedGcm = openssl_decrypt($encrypted, $method, $key, OPENSSL_RAW_DATA, $iv, $tag);
        //$key = openssl_random_pseudo_bytes(8, $strong);
        //$output->writeln(bin2hex($key));
        //$output->writeln($strong);
        //$iv = openssl_random_pseudo_bytes(8, $strong);
        //$output->writeln(bin2hex($iv));
        //$output->writeln($strong);
        //$output->writeln(openssl_get_cipher_methods());
        $result = [];
        for ($i = 0; $i < 1000000; $i++) {
            $int = random_int(1, 6);
            if (isset($result[$int])) {
                $result[$int]++;
            } else {
                $result[$int] = 1;
            }
        }
        dd($result);
        $time     = microtime(1);
        $now      = DateTime::nowWithMicroSecond();
        $format   = 'Y-m-d H:i:s.u';
        $timezone = new \DateTimeZone('Europe/Moscow');
        $output->writeln((new \DateTime($now))->setTimezone($timezone)->format($format));

        $output->writeln(DateTime::tsWithMicroSecond());
        $output->writeln(DateTime::nowWithMicroSecond());
        $output->writeln(DateTime::nowWithMilliSecond());
        $output->writeln(microtime(1) - $time);

        return Command::SUCCESS;
    }

    protected function cmd1(InputInterface $input, OutputInterface $output): void
    {
        $username = $input->getOption('u');
        $output->writeln('cmd1:' . $username);
    }

    protected function enum(InputInterface $input, OutputInterface $output): void
    {
        dump('enum: ' . Status::Closed);
        dump(trans('Success'));
        dump(trans('AdminTitle'));
        dump(trans('RoleNameAlreadyExist'));
        dump(StatusCode::getMsg(11111));
    }

    protected function arrayMerge(InputInterface $input, OutputInterface $output): void
    {
        $a = [
            'a' => 'aaaaaaa',
            'b' => 'bbbbb',
        ];
        $b = [
            'c' => 'ccccc',
        ];
        dump(array_merge($a, $b));
        dump($a + $b);

        $a = ['aaaaa', 'bbbbbb'];
        $b = ['cccccc'];
        dump(array_merge($a, $b));
        dump($a + $b);

        $a = [1, 2];
        $b = [3];
        dump(array_merge($a, $b));
        dump($a + $b);
    }

    protected function v(): void
    {
        $result = v::alnum()->length(1, 15)->validate('ab');
        dump($result);
        $result = v::notBlank()->validate('   ');
        dump($result);
        $result = v::notEmpty()->validate('   ');
        dump($result);
        $result = v::nullable(v::number())->validate('   ');
        dump($result);
        $result = v::digit()->validate(11); // true
        dump($result);
        $result = v::number()->validate(1.1); // true
        dump($result);
    }

    protected function regex(): void
    {
        preg_match('/^[a-z][a-z0-9]{1,15}/i', 's32432', $m);
        dump($m);
    }

}
