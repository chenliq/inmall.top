<?php

namespace app\command;

use app\enum\task\Status;
use Symfony\Component\Console\Attribute\AsCommand;
use app\model\Enum as EnumModel;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name       : 'enum',
    description: '枚举处理脚本',
)]
class Enum extends MultiCmd
{

    /**
     * @return void
     */
    protected function configure(): void
    {
        parent::configure();
    }

    /**
     * 从数据库导出到枚举文件
     *
     * @param  InputInterface   $input
     * @param  OutputInterface  $output
     *
     * @return int
     */
    protected function export(InputInterface $input, OutputInterface $output): int
    {
        $enums = EnumModel::with('items')->get();
        foreach ($enums as $enum) {
            $cases      = $enum->items->toArray();
            $enum->name = strtr($enum->name, '\\', '/');
            $namespace  = dirname($enum->name);
            $baseName   = ucwords(basename($enum->name));
            if ($namespace != '.') {
                $file      = base_path() . '/app/enum/' . $namespace . '/' . $baseName . '.php';
                $namespace = 'namespace app\\enum\\' . $namespace . ';';
            } else {
                $file      = base_path() . '/app/enum/' . $baseName . '.php';
                $namespace = 'namespace app\\enum;';
            }

            $output->writeln($file);
            $header = [
                '<?php',
                '',
                $namespace,
            ];
            if ($enum->use_base_trait) {
                $lines = [
                    'use app\enum\trait\Base;',
                    '',
                ];
            } else {
                $lines = [
                    '',
                ];
            }
            $annotation = [
                '/**',
                ' * ' . $enum->title,
                ' */',
            ];
            $generate   = [];
            $generate[] = join("\n", $annotation);
            $generate[] = 'class ' . $baseName;
            $generate[] = '{';
            if ($enum->use_base_trait) {
                $generate[] = '    use Base;';
            }
            $generate[] = '';

            $maxCaseNameLength  = 0;
            $maxCaseValueLength = 0;
            foreach ($cases as $case) {
                $maxCaseNameLength  = max($maxCaseNameLength, strlen($case['name']));
                $maxCaseValueLength = max($maxCaseValueLength, strlen($case['value']));
            }

            foreach ($cases as $case) {
                $caseNme    = sprintf('%-' . $maxCaseNameLength . 's', ucfirst($case['name']));
                $generate[] = '    public const int ' . $caseNme . ' = ' . $case['value'] . ';';
                $generate[] = '';
            }

            // enums
            $generate[] = '    public const array ENUMS = [';
            $generate2  = ['    public const array VALUE_MAP = ['];
            foreach ($cases as $case) {
                $len         = ($maxCaseNameLength - (strlen($case['name'])));
                $caseNme     = sprintf('\'%s\'%-' . $len . 's', ucfirst($case['name']), '');
                $caseValue   = sprintf('%-' . $maxCaseValueLength . 's', $case['value']);
                $generate[]  = '        ' . $caseNme . ' => ' . $caseValue . ',';
                $generate2[] = '        ' . $caseValue . ' => ' . $caseNme . ',';

            }
            $generate[]  = '    ];';
            $generate[]  = '';
            $generate2[] = '    ];';
            $generate2[] = '';
            $generate    = array_merge($generate, $generate2);
            // 列表
            if ($enum->use_list) {
                $generate[] = '    public const array LIST = [';
                foreach ($cases as $case) {
                    $caseValue  = sprintf('%-' . $maxCaseValueLength . 's', $case['value']);
                    $generate[] = '        ' . $caseValue . ' => \'' . $case['text'] . '\',';
                }
                $generate[] = '    ];';
                $generate[] = '';
            }
            // 下拉框
            if ($enum->to_select) {
                $generate[] = '    public const array TO_SELECT_MAP = [';
                foreach ($cases as $case) {
                    $len        = ($maxCaseNameLength - (strlen($case['name'])));
                    $caseNme    = sprintf('\'%s\'%-' . $len . 's', ucfirst($case['name']), '');
                    $generate[] = '        ' . $caseNme . ' => \'' . $case['text'] . '\',';
                }
                $generate[] = '    ];';
            }

            $generate[] = '    // generate end';

            if (is_file($file)) {
                $pattern = "~([\s\S]+?namespace \S+;)([\s\S]+?)(/\*\*\n[\s\S]*?\*/?)?(\nclass[\s\S]+?)\n[\s\S]+?// generate end([\s\S]+)~";
                $code    = file_get_contents($file);
                preg_match_all($pattern, $code, $m);
                $replace = '';
                if ($m[1] && !$m[1][0]) {
                    $replace .= "\n";
                }
                $replace .= join("\n", $header) . '\\2' . join("\n", $generate) . '\\5';
                $code    = preg_replace($pattern, $replace, $code);
            } else {
                $lines   = array_merge($header, $lines, $generate);
                $lines[] = '';
                $lines[] = '}';

                $code = join("\n", $lines);
            }
            //dump($file, $code);
            file_put_contents($file, $code);
        }

        return self::SUCCESS;
    }

    /**
     * 从定义的枚举中导入到数据库
     *
     * @param  InputInterface   $input
     * @param  OutputInterface  $output
     *
     * @return void
     */
    protected function import(InputInterface $input, OutputInterface $output)
    {

    }

    protected function demo()
    {
        dump(Status::toEnums());
        dump(Status::toList());
        dump(Status::toSelect());
        dump(Status::getNameByValue(3));
        dump(Status::Pause);
        dump(Status::getNameByText('已暂停'));
        dump(Status::getValueByText('已暂停'));
    }

}
