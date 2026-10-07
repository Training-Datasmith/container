<?php

declare(strict_types=1);

namespace Psr\Container\Tests\Fixtures;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;

final class ContainerError extends RuntimeException implements ContainerExceptionInterface
{
}
