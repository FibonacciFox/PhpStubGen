<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Callable object representing callback to a routine. Performs dynamic binding to actual method and provides  interface.
 */
abstract class PhpCallback implements \Pchp\Core\IPhpCallable
{
    /**
     * @var bool
     * Gets value indicating the callback is valid.
     */
    public $IsValid;

    /**
     * @var bool
     * Gets value indicating the callback has been already resolved.
     */
    public $IsResolved;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \Pchp\Core\PhpCallback Create(\Pchp\Core\PhpCallable $callable)
     * @method \Pchp\Core\PhpCallback Create(string $function, \System\RuntimeTypeHandle $callerCtx, \System\Object $callerObj)
     * @method \Pchp\Core\PhpCallback Create(\Pchp\Core\PhpValue $item1, \Pchp\Core\PhpValue $item2, \System\RuntimeTypeHandle $callerCtx, \System\Object $callerObj)
     * @method \Pchp\Core\PhpCallback Create(\System\Object $targetInstance, string $methodName, \System\RuntimeTypeHandle $callerCtx)
     */
    /**
     * Gets value indicating this instance represents the same callback as .
     * @param \Pchp\Core\PhpCallback $other The other instance to compare with.
     * @return bool Both callbacks represents the same routine.
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \Pchp\Core\IPhpCallable $callable
     * @return \Pchp\Core\PhpCallback
     */
    public static function Create($callable) {}

    /**
     * @return \Pchp\Core\PhpCallback
     */
    public static function CreateInvalid() {}

    /**
     * Binds callback to given late static bound type.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\Reflection\PhpTypeInfo $static
     * @return \Pchp\Core\PhpCallable
     */
    public function BindToStatic($ctx, $static) {}

    /**
     * Gets value representing the callback. Used for human readable representation of the callback.
     * @return \Pchp\Core\PhpValue
     */
    public function ToPhpValue() {}

    /**
     * Invokes the callback with no arguments.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpValue
     */
    public function Invoke($ctx) {}

}
