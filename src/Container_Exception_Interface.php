<?php

declare (strict_types=1);
namespace Psr\Container;

use Throwable;

/**
 * Marker interface for all exceptions thrown by a PSR-11 container.
 *
 * Catching this interface allows consumers to handle every container-related
 * error with a single catch block. All exceptions thrown by get() MUST
 * implement this interface, enabling callers to distinguish container errors
 * from unrelated application exceptions.
 *
 * @since 1.0
 * @see https://www.php-fig.org/psr/psr-11/
 */
interface Container_Exception_Interface extends Throwable
{
}