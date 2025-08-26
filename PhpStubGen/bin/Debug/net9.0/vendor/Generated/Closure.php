<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type Closure
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Closure implements \Pchp\Core\IPhpCallable, \Pchp\Core\IPhpPrintable
{
    /**
     * Duplicates a closure with a specific bound object and class scope.
     * @param \Closure $closure
     * @param \System\Object $newthis
     * @param \Pchp\Core\PhpValue $newscope
     * @return \Closure
     */
    public static function bind($closure, $newthis, $newscope = null) {}

    /**
     * Create and return a new anonymous function from given callable using the current scope. This method checks if the callable is callable in the current scope and throws a TypeError if it is not.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpCallable $callable
     * @return \Closure
     */
    public static function fromCallable($ctx, $callable) {}

    /**
     * Invokes the callback with no arguments.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpValue
     */
    public function Invoke($ctx) {}

    /**
     * Gets PHP value representing the callback.
     * @return \Pchp\Core\PhpValue
     */
    public function ToPhpValue() {}

}
