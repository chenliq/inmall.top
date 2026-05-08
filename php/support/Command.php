<?php

namespace support;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use SplFileInfo;
use Symfony\Component\Console\Command\Command as Commands;
use RuntimeException;

class Command extends \Webman\Console\Command
{

    public bool $isListInit = false;

    /**
     * @param $path
     * @param  $namespace
     *
     * @return void
     */
    public function installCommands($path, $namespace = 'app\command'): void
    {
        $argv = $_SERVER['argv'] ?? [];
        $dir_iterator = new RecursiveDirectoryIterator($path);
        $iterator     = new RecursiveIteratorIterator($dir_iterator);

        if (count($argv) > 1) {
            $this->isListInit = false;
        } else {
            $this->isListInit = true;
        }

        foreach ($iterator as $file) {
            /** @var SplFileInfo $file */
            if (str_starts_with($file->getFilename(), '.')) {
                continue;
            }
            if ($file->getExtension() !== 'php') {
                continue;
            }
            // abc\def.php
            $relativePath = str_replace(str_replace('/', '\\', $path . '\\'), '',
                str_replace('/', '\\', $file->getRealPath()));
            // app\command\abc
            $realNamespace = trim($namespace . '\\' . trim(dirname(str_replace('\\', DIRECTORY_SEPARATOR,
                    $relativePath)), '.'), '\\');
            $realNamespace = str_replace('/', '\\', $realNamespace);
            // app\command\doc\def
            $className = trim($realNamespace . '\\' . $file->getBasename('.php'), '\\');
            if (!class_exists($className) || !is_a($className, Commands::class, true)) {
                continue;
            }
            $reflection = new ReflectionClass($className);
            if ($reflection->isAbstract()) {
                continue;
            }

            $commandName = $argv[1] ?? null;

            $attributes = $reflection->getAttributes();
            foreach ($attributes as $attribute) {
                if ($attribute->getName() == 'Symfony\Component\Console\Attribute\AsCommand') {
                    $name  = $attribute->newInstance()->name ?? '';
                    $names = explode('|', $name);
                    if (!$this->isListInit && !in_array($commandName, $names)) {
                        continue;
                    }
                    $command = new $className();
                    $this->add($command);
                }
            }
        }
    }
}