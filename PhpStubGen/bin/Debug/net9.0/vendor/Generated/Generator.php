<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type Generator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Generator implements \Iterator
{
    /**
     * Rewinds the iterator to the first element.
     * @return void
     */
    public function rewind() {}

    /**
     * Moves forward to next element.
     * @return void
     */
    public function next() {}

    /**
     * Checks if there is a current element after calls to  or .
     * @return bool bool.
     */
    public function valid() {}

    /**
     * Returns the key of the current element.
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * Returns the current element (value).
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * Get the return value of a generator
     * @return \Pchp\Core\PhpValue Returns the generator's return value once it has finished executing.
     */
    public function getReturn() {}

    /**
     * Sends a  to the generator and forwards to next element.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpValue Returns the yielded value.
     */
    public function send($value) {}

    /**
     * Throw an exception into the generator
     * @param \System\Exception $exception Exception to throw into the generator.
     * @return \Pchp\Core\PhpValue Returns the yielded value.
     */
    public function throw($exception) {}

    /**
     * Serialize callback.
     * @return void
     */
    public function __wakeup() {}

}
