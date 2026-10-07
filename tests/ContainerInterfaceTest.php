<?php

declare(strict_types=1);

namespace Psr\Container\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionClass;
use ReflectionMethod;

final class ContainerInterfaceTest extends TestCase
{
    public function testIsInterfaceInPackageNamespace(): void
    {
        $reflection = new ReflectionClass(ContainerInterface::class);

        self::assertTrue($reflection->isInterface());
        self::assertSame('Psr\Container', $reflection->getNamespaceName());
        self::assertSame([], $reflection->getInterfaces());
    }

    public function testDeclaresOnlyGetAndHas(): void
    {
        $reflection = new ReflectionClass(ContainerInterface::class);

        $methodNames = array_map(
            static fn (ReflectionMethod $method): string => $method->getName(),
            $reflection->getMethods()
        );
        self::assertSame(['get', 'has'], $methodNames);
        self::assertSame([], $reflection->getConstants());
    }

    public function testGetSignature(): void
    {
        $method = new ReflectionMethod(ContainerInterface::class, 'get');

        self::assertTrue($method->isPublic());
        self::assertFalse($method->isStatic());
        self::assertFalse($method->isVariadic());

        $parameters = $method->getParameters();
        self::assertCount(1, $parameters);

        $id = $parameters[0];
        self::assertSame('id', $id->getName());
        self::assertTrue($id->hasType());
        self::assertSame('string', (string) $id->getType());
        self::assertFalse($id->isOptional());
        self::assertFalse($id->isPassedByReference());

        self::assertNull($method->getReturnType());
    }

    public function testHasSignature(): void
    {
        $method = new ReflectionMethod(ContainerInterface::class, 'has');

        self::assertTrue($method->isPublic());
        self::assertFalse($method->isStatic());
        self::assertFalse($method->isVariadic());

        $parameters = $method->getParameters();
        self::assertCount(1, $parameters);

        $id = $parameters[0];
        self::assertSame('id', $id->getName());
        self::assertTrue($id->hasType());
        self::assertSame('string', (string) $id->getType());
        self::assertFalse($id->isOptional());
        self::assertFalse($id->isPassedByReference());

        $returnType = $method->getReturnType();
        self::assertNotNull($returnType);
        self::assertSame('bool', $returnType->getName());
        self::assertFalse($returnType->allowsNull());
    }

    public function testGetDocblock(): void
    {
        $method = new ReflectionMethod(ContainerInterface::class, 'get');
        $docblock = (string) $method->getDocComment();

        self::assertStringContainsString('@param string $id', $docblock);
        self::assertStringContainsString('@return mixed', $docblock);
        self::assertStringContainsString('@throws NotFoundExceptionInterface', $docblock);
        self::assertStringContainsString('@throws ContainerExceptionInterface', $docblock);
        self::assertStringContainsString('No entry was found for **this** identifier.', $docblock);
    }

    public function testHasDocblock(): void
    {
        $method = new ReflectionMethod(ContainerInterface::class, 'has');
        $docblock = (string) $method->getDocComment();

        self::assertStringContainsString('@param string $id', $docblock);
        self::assertStringContainsString('@return bool', $docblock);
        self::assertStringContainsString(
            '`has($id)` returning true does not mean that `get($id)` will not throw an exception.',
            $docblock
        );
        self::assertStringContainsString(
            'It does however mean that `get($id)` will not throw a `NotFoundExceptionInterface`.',
            $docblock
        );
    }
}
