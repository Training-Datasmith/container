<?php

declare(strict_types=1);

namespace Psr\Container\Tests\Fixtures;

use Psr\Container\ContainerInterface;

final class MemoryContainer implements ContainerInterface
{
    /** @var array<string, mixed> */
    private array $entries;

    /**
     * @param array<string, mixed> $entries
     */
    public function __construct(array $entries = [])
    {
        $this->entries = $entries;
    }

    public function get(string $id)
    {
        if (!array_key_exists($id, $this->entries)) {
            throw new NotFoundException(sprintf('No entry found for identifier "%s".', $id));
        }

        return $this->entries[$id];
    }

    public function has(string $id): bool
    {
        return array_key_exists($id, $this->entries);
    }
}
