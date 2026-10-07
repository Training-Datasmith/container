<?php

declare(strict_types=1);

namespace Psr\Container\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\Tests\Fixtures\MemoryContainer;
use ReflectionMethod;
use stdClass;
use TypeError;

final class ConformingContainerTest extends TestCase
{
    public function testMethodsPrototypeIsTheProductionInterface(): void
    {
        $get = new ReflectionMethod(MemoryContainer::class, 'get');
        $has = new ReflectionMethod(MemoryContainer::class, 'has');

        self::assertSame(ContainerInterface::class, $get->getPrototype()->getDeclaringClass()->getName());
        self::assertSame(ContainerInterface::class, $has->getPrototype()->getDeclaringClass()->getName());
    }

    public function testGetReturnsMixedEntriesIncludingEmptyValues(): void
    {
        $object = new stdClass();
        $container = new MemoryContainer([
            'string' => 'value',
            'zero' => 0,
            'false' => false,
            'empty_string' => '',
            'array' => [],
            'null' => null,
            'object' => $object,
        ]);

        /** @var ContainerInterface $container */
        self::assertTrue($container->has('string'));
        self::assertSame('value', $container->get('string'));

        self::assertTrue($container->has('zero'));
        self::assertSame(0, $container->get('zero'));

        self::assertTrue($container->has('false'));
        self::assertFalse($container->get('false'));

        self::assertTrue($container->has('empty_string'));
        self::assertSame('', $container->get('empty_string'));

        self::assertTrue($container->has('array'));
        self::assertSame([], $container->get('array'));

        self::assertTrue($container->has('null'));
        self::assertNull($container->get('null'));

        self::assertTrue($container->has('object'));
        self::assertSame($object, $container->get('object'));
    }

    public function testUnknownIdHasFalseAndGetThrowsNotFound(): void
    {
        /** @var ContainerInterface $container */
        $container = new MemoryContainer();

        self::assertFalse($container->has('missing'));

        try {
            $container->get('missing');
            self::fail('Expected NotFoundExceptionInterface to be thrown.');
        } catch (NotFoundExceptionInterface $exception) {
            self::assertInstanceOf(ContainerExceptionInterface::class, $exception);
        }
    }

    public function testNonStringIdIsRejected(): void
    {
        /** @var ContainerInterface $container */
        $container = new MemoryContainer(['id' => 'value']);

        $this->expectException(TypeError::class);
        $container->get(123);
    }

    public function testNonStringIdIsRejectedForHas(): void
    {
        /** @var ContainerInterface $container */
        $container = new MemoryContainer(['id' => 'value']);

        $this->expectException(TypeError::class);
        $container->has(123);
    }
}
