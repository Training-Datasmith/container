<?php

declare(strict_types=1);

namespace Psr\Container\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\Tests\Fixtures\ContainerError;
use Psr\Container\Tests\Fixtures\NotFoundException;
use ReflectionClass;
use ReflectionMethod;
use Throwable;

final class NotFoundExceptionInterfaceTest extends TestCase
{
    public function testIsEmptyInterface(): void
    {
        $reflection = new ReflectionClass(NotFoundExceptionInterface::class);

        self::assertTrue($reflection->isInterface());
        self::assertSame([], self::methodsDeclaredOn($reflection));
    }

    public function testExtendsContainerExceptionInterfaceOnly(): void
    {
        $reflection = new ReflectionClass(NotFoundExceptionInterface::class);

        self::assertStringContainsString(
            'extends ContainerExceptionInterface',
            (string) file_get_contents($reflection->getFileName())
        );
    }

    public function testInheritsThrowableThroughContainerException(): void
    {
        $reflection = new ReflectionClass(NotFoundExceptionInterface::class);

        self::assertTrue($reflection->isSubclassOf(ContainerExceptionInterface::class));
        self::assertTrue($reflection->isSubclassOf(Throwable::class));

        $implementor = new ReflectionClass(NotFoundException::class);
        self::assertStringContainsString(
            'implements NotFoundExceptionInterface',
            (string) file_get_contents($implementor->getFileName())
        );
    }

    public function testGenericContainerErrorIsNotNotFound(): void
    {
        $error = new ContainerError('generic');

        self::assertInstanceOf(ContainerExceptionInterface::class, $error);
        self::assertNotInstanceOf(NotFoundExceptionInterface::class, $error);
    }

    /**
     * @return list<ReflectionMethod>
     */
    private static function methodsDeclaredOn(ReflectionClass $reflection): array
    {
        return array_values(array_filter(
            $reflection->getMethods(),
            static fn (ReflectionMethod $method): bool => $method->getDeclaringClass()->getName() === $reflection->getName()
        ));
    }
}
