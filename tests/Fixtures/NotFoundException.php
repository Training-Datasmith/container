<?php

declare(strict_types=1);

namespace Psr\Container\Tests\Fixtures;

use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;

final class NotFoundException extends RuntimeException implements NotFoundExceptionInterface
{
}
