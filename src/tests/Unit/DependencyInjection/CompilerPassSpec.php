<?php

declare(strict_types=1);

namespace App\Tests\Unit\DependencyInjection;

use ReflectionClass;
use ReflectionException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CompilerPassSpec extends KernelTestCase
{
    /**
     * @throws ReflectionException
     */
    public function testShouldImplementAnyCustomCompilerPasses(): void
    {
        $kernelRef = new ReflectionClass($this->getKernelClass());
        $buildRef = $kernelRef->getMethod('build');

        $filename = $buildRef->getFileName();
        $startLine = $buildRef->getStartLine();
        $endLine = $buildRef->getEndLine();
        $length = $endLine - $startLine;

        $source = file($filename);
        $body = implode("", array_slice($source, $startLine, $length));

        self::assertStringContainsString('->addCompilerPass(', $body);

    }
}