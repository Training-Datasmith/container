<?php

declare(strict_types=1);

/**
 * Example: Using PSR-11 Container_Interface as an interoperable service locator.
 *
 * Libraries should type-hint Container_Interface so they work with any
 * PSR-11 compliant container (PHP-DI, Symfony DI, Laravel Container, etc.).
 */

use Psr\Container\Container_Interface;
use Psr\Container\Not_Found_Exception_Interface;

// --- A library that accepts any PSR-11 container ---

final class Command_Bus
{
    public function __construct(private readonly Container_Interface $container) {}

    /**
     * Resolve and invoke the handler for the given command class name.
     *
     * @param object $command The command object to handle.
     * @throws \RuntimeException If no handler is registered for this command.
     */
    public function dispatch(object $command): void
    {
        $handler_id = $command::class . 'Handler';

        try {
            $handler = $this->container->get($handler_id);
        } catch (Not_Found_Exception_Interface $e) {
            throw new \RuntimeException(
                "No handler registered for command: {$command::class}",
                0,
                $e,
            );
        }

        $handler->handle($command);
    }
}

// --- Minimal in-memory container for illustration ---

final class Simple_Container implements Container_Interface
{
    /** @var array<string, callable> */
    private array $bindings = [];

    public function bind(string $id, callable $factory): void
    {
        $this->bindings[$id] = $factory;
    }

    public function get(string $id): mixed
    {
        if (!$this->has($id)) {
            throw new class("No binding for: $id") extends \RuntimeException
                implements \Psr\Container\Not_Found_Exception_Interface {};
        }
        return ($this->bindings[$id])($this);
    }

    public function has(string $id): bool
    {
        return isset($this->bindings[$id]);
    }
}

// --- Wiring ---

$container = new Simple_Container();

// Register a service by a string alias — the consuming code never sees the concrete class.
$container->bind('mailer', fn() => new \stdClass());

// Check existence without triggering construction.
if ($container->has('mailer')) {
    $mailer = $container->get('mailer');
}
