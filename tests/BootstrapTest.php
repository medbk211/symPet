<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class BootstrapTest extends KernelTestCase
{
    public function testKernelBootsInTestEnvironment(): void
    {
        self::bootKernel(['debug' => false]);

        $container = static::getContainer();

        self::assertSame('test', $container->getParameter('kernel.environment'));
        self::assertFalse($container->getParameter('kernel.debug'));
    }
}
