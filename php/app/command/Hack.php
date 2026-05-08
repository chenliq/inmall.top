<?php

namespace app\command;

use Akbv\PhpSkype\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'hack',
    description: '系统添加钩子相关的工具',
)]
class Hack extends MultiCmd
{

    /**
     * @return void
     */
    protected function configure(): void
    {
        parent::configure();
    }

    protected function domains(InputInterface $input, OutputInterface $output): void
    {
        $file    = base_path() . '/vendor/workerman/webman-framework/src/App.php';
        $content = file_get_contents($file);
        $pattern = '/( +public[\s]+function[\s]+onMessage\(\$connection,[\s]+\$request\)[\s]+' .
                   '\{[\s]+try[\s]+\{?)([\s]+Context\:\:set)/';
        $replace = <<<'HOOK'
        $1
        
                    // 根据多域名配置，自动解析对应的应用
                    $domains = config('domain');
        
                    $appDomain = array_slice(explode('.', $request->host()), 0, -2);
                    $appDomain = join('.', $appDomain);
        
                    if (isset($domains[$appDomain])) {
                        $request->app = $domains[$appDomain];
                        $path = '/' . $domains[$appDomain] . $request->path();
                    } else {
                        $path = $request->path();
                    }
        $2
        HOOK;
        $content = preg_replace($pattern, $replace, $content);

        file_put_contents($file, $content);
    }
}