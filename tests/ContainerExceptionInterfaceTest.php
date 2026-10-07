<?php

declare(strict_types=1);

namespace Psr\Container\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\Tests\Fixtures\ContainerError;
use ReflectionClass;
use ReflectionMethod;
use Throwable;

final class ContainerExceptionInterfaceTest extends TestCase
{
    public function testIsEmptyInterface(): void
    {
        $reflection = new ReflectionClass(ContainerExceptionInterface::class);

        self::assertTrue($reflection->isInterface());
        self::assertSame('Psr\Container', $reflection->getNamespaceName());
        self::assertSame([], self::methodsDeclaredOn($reflection));
        self::assertSame([], $reflection->getConstants());
    }

    public function testExtendsThrowableDirectly(): void
    {
        $reflection = new ReflectionClass(ContainerExceptionInterface::class);

        self::assertStringContainsString(
            'extends Throwable',
            (string) file_get_contents($reflection->getFileName())
        );
        self::assertTrue($reflection->isSubclassOf(Throwable::class));
        self::assertFalse($reflection->isSubclassOf(NotFoundExceptionInterface::class));
    }

    public function testImplementorIsCatchable(): void
    {
        $caught = null;

        try {
            throw new ContainerError('container failure');
        } catch (ContainerExceptionInterface $exception) {
            $caught = $exception;
        }

        self::assertInstanceOf(ContainerExceptionInterface::class, $caught);
        self::assertInstanceOf(Throwable::class, $caught);
        self::assertSame('container failure', $caught->getMessage());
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
