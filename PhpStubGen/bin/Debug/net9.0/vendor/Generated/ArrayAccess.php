<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type ArrayAccess
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface to provide accessing objects as arrays.
 */
interface ArrayAccess
{
    /**
     * Returns the value at specified offset.
     * @param \Pchp\Core\PhpValue $offset
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($offset);

    /**
     * Assigns a value to the specified offset.
     * @param \Pchp\Core\PhpValue $offset
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($offset, $value);

    /**
     * Unsets an offset.
     * @param \Pchp\Core\PhpValue $offset
     * @return void
     */
    public function offsetUnset($offset);

    /**
     * Whether an offset exists.
     * @param \Pchp\Core\PhpValue $offset
     * @return bool
     */
    public function offsetExists($offset);

}
