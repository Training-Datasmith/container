<?php

declare (strict_types=1);
namespace Psr\Container;

/**
 * Thrown when get() is called with an identifier that has no binding.
 *
 * This exception signals that the $id passed to get() is not registered
 * in the container at all — as opposed to a binding that exists but fails
 * to construct, which would throw a plain Container_Exception_Interface.
 *
 * Catching this exception separately from Container_Exception_Interface
 * lets consumers handle missing optional services gracefully without also
 * suppressing misconfiguration errors.
 *
 * @since 1.0
 * @see Container_Interface::has() Check before calling get() to avoid this exception.
 */
interface Not_Found_Exception_Interface extends Container_Exception_Interface
{
}