<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.RoutineInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Runtime information about a function.
 */
abstract class RoutineInfo implements \Pchp\Core\IPhpCallable, \System\ICloneable
{
    /**
     * @var int
     * Index to the routine slot. 0 is an uninitialized index.
     */
    public $Index;

    /**
     * @var bool
     * Gets value indicating the routine was declared in a users code. Otherwise the function is a library function.
     */
    public $IsUserFunction;

    /**
     * @var string
     * Gets the routine name, cannot be null or empty.
     */
    public $Name;

    /**
     * @var \Pchp\Core\PhpCallable
     * Gets routine callable delegate.
     */
    public $PhpCallable;

    /**
     * @var array
     * Gets methods representing the routine.
     */
    public $Methods;

    /**
     * @var \Pchp\Core\Reflection\PhpTypeInfo
     * Gets the method declaring type. Might get null if the routine represents a global function or a delegate.
     */
    public $DeclaringType;

    /**
     * @method \Pchp\Core\Reflection\RoutineInfo CreateUserRoutine(string $name, \System\RuntimeMethodHandle $handle, array $overloads)
     * @method \Pchp\Core\Reflection\RoutineInfo CreateUserRoutine(string $name, \System\Delegate $delegate)
     */
    /**
     * Creates instance of  representing a CLR methods (handling overloads).
     * @param string $name Function name.
     * @param array $handles CLR methods.
     * @return \Pchp\Core\Reflection\RoutineInfo Instance of routine info with uninitialized slot index and unbound delegate.
     */
    public static function CreateUserRoutine($name, $handles) {}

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

    /**
     * @return \System\Object
     */
    public function Clone() {}

}
