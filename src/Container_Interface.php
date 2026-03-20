<?php

declare (strict_types=1);
namespace Psr\Container;

/**
 * Describes the interface of a container that exposes methods to read its entries.
 *
 * A container is a registry that maps string identifiers to fully-constructed
 * service objects. Entries are typically class names, interface names, or
 * arbitrary string aliases configured at bootstrap time.
 *
 * @since 1.0
 * @see https://www.php-fig.org/psr/psr-11/
 */
interface Container_Interface
{
    /**
     * Finds an entry of the container by its identifier and returns it.
     *
     * The container resolves all dependencies of the requested entry
     * automatically, constructing the object graph as needed. The returned
     * value MUST match the type associated with $id in the container
     * configuration (e.g., if $id is an interface name, the returned object
     * MUST implement that interface).
     *
     * @param string $id The identifier of the entry to look for. Typically a
     *   fully-qualified class name, interface name, or a named alias string.
     *
     * @throws Not_Found_Exception_Interface If no entry is registered for
     *   this $id. Callers can catch this to handle optional dependencies.
     * @throws Container_Exception_Interface If an error occurs while
     *   constructing or retrieving the entry (e.g., a circular dependency
     *   or misconfiguration).
     *
     * @return mixed The resolved entry associated with the given $id.
     *
     * @since 1.0
     */
    public function get(string $id): mixed;

    /**
     * Returns true if the container can return an entry for the given identifier.
     * Returns false otherwise.
     *
     * `has($id)` returning true does not mean that `get($id)` will not throw
     * an exception. It does however mean that `get($id)` will not throw a
     * `Not_Found_Exception_Interface`. Errors during construction will still
     * surface as `Container_Exception_Interface` from `get()`.
     *
     * This method SHOULD NOT trigger construction of the entry; it is intended
     * as a lightweight check for the existence of a binding.
     *
     * @param string $id The identifier of the entry to check.
     *
     * @return bool True if the container has a binding for this $id, regardless
     *   of whether the bound value can be successfully constructed.
     *
     * @since 1.0
     */
    public function has(string $id): bool;
}