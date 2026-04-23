<?php

declare(strict_types=1);

namespace App\Tests;

use App\Kernel;

final class TestKernel extends Kernel
{
    public function getCacheDir(): string
    {
        return $this->getTempRoot().DIRECTORY_SEPARATOR.'cache';
    }

    public function getLogDir(): string
    {
        return $this->getTempRoot().DIRECTORY_SEPARATOR.'log';
    }

    private function getTempRoot(): string
    {
        return sys_get_temp_dir().DIRECTORY_SEPARATOR.'sympet'.DIRECTORY_SEPARATOR.md5(__DIR__);
    }
}
