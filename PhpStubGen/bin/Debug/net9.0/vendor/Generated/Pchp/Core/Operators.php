<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Operators
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Operators
{
    /**
     * @method bool IsEmpty(\System\Object $value)
     * @method \Pchp\Core\IPhpArray EnsureArray(\System\Object $obj)
     * @method \Pchp\Core\IPhpArray GetListAccess(\System\Object $value)
     * @method string GetItemValue(string $value, \Pchp\Core\IntStringKey $key)
     * @method string GetItemValue(string $value, \Pchp\Core\PhpValue $index, bool $quiet)
     * @method \Pchp\Core\PhpValue GetItemValue(\Pchp\Core\PhpValue $value, \Pchp\Core\PhpValue $index, bool $quiet)
     * @method \Pchp\Core\PhpValue GetItemValue(\Pchp\Core\PhpValue $value, \Pchp\Core\PhpValue $index, bool $quiet, bool $propertiesAsItems)
     * @method \Pchp\Core\PhpValue GetItemValue(\System\Object $obj, \Pchp\Core\PhpValue $index, bool $quiet, bool $propertiesAsItems)
     * @method int GetItemOrdValue(string $value, int $index)
     * @method int GetItemOrdValue(\Pchp\Core\PhpString $value, int $index)
     * @method bool offsetExists(\Pchp\Core\PhpArray $value, string $index)
     * @method bool offsetExists(\Pchp\Core\PhpArray $value, \Pchp\Core\PhpValue $index)
     * @method bool offsetExists(string $value, \Pchp\Core\PhpValue $index)
     * @method bool offsetExists(string $value, int $index)
     * @method bool offsetExists(\Pchp\Core\PhpString $value, int $index)
     * @method bool offsetExists(\System\Object $obj, \Pchp\Core\PhpValue $index)
     * @method bool offsetExists(\System\Collections\IDictionary $obj, \Pchp\Core\PhpValue $index)
     * @method bool offsetExists(\Pchp\Core\PhpAlias $alias, \Pchp\Core\PhpValue $index)
     * @method bool offsetExists(\Pchp\Core\PhpValue $value, \Pchp\Core\PhpValue $index)
     * @method \Pchp\Core\PhpValue RuntimePropertyGetValue(\Pchp\Core\Context $ctx, \Pchp\Core\Reflection\PhpTypeInfo $type, \System\Object $instance, string $propertyName, bool $quiet)
     * @method \Pchp\Core\Reflection\PhpTypeInfo GetParent(\Pchp\Core\Reflection\PhpTypeInfo $self)
     * @method \Pchp\Core\IPhpEnumerator GetForeachEnumerator(\System\Object $obj, bool $aliasedValues, \System\RuntimeTypeHandle $caller)
     * @method \Pchp\Core\IPhpEnumerator GetForeachEnumerator(\Pchp\Core\PhpValue $value, bool $aliasedValues, \System\RuntimeTypeHandle $caller)
     * @method void SetGeneratorCurrent(\Generator $g, \Pchp\Core\PhpValue $value, \Pchp\Core\PhpValue $key)
     * @method void Echo(string $value, \Pchp\Core\Context $ctx)
     * @method void Echo(\Pchp\Core\PhpString $value, \Pchp\Core\Context $ctx)
     * @method void Echo(array $value, \Pchp\Core\Context $ctx)
     * @method void Echo(\Pchp\Core\PhpNumber $value, \Pchp\Core\Context $ctx)
     * @method void Echo(\Pchp\Core\PhpValue $value, \Pchp\Core\Context $ctx)
     * @method void Echo(\Pchp\Core\PhpAlias $value, \Pchp\Core\Context $ctx)
     * @method void Echo(float $value, \Pchp\Core\Context $ctx)
     * @method void Echo(int $value, \Pchp\Core\Context $ctx)
     * @method void Echo(int $value, \Pchp\Core\Context $ctx)
     * @method void Echo(bool $value, \Pchp\Core\Context $ctx)
     */
    /**
     * Assigns a PHP value to an aliased place.
     * @param \Pchp\Core\PhpAlias $target Target of the assignment.
     * @param \Pchp\Core\PhpValue $value Value to be assigned.
     * @return void
     */
    public static function SetValue($target, $value) {}

    /**
     * Implementation of PHP isset operator.
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function IsSet($value) {}

    /**
     * Implements empty operator.
     * @param \Pchp\Core\PhpValue $value
     * @return bool
     */
    public static function IsEmpty($value) {}

    /**
     * @param \ArrayAccess $obj
     * @return \Pchp\Core\IPhpArray
     */
    public static function EnsureArray($obj) {}

    /**
     * Gets  to be used as R-value of list expression.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\IPhpArray
     */
    public static function GetListAccess($value) {}

    /**
     * Implements [] operator on .
     * @param string $value String to be accessed as array.
     * @param int $index Index.
     * @return string Character on index or empty string if index is our of range.
     */
    public static function GetItemValue($value, $index) {}

    /**
     * Implements [] operator on  with isset semantics.
     * @param string $value
     * @param \Pchp\Core\IntStringKey $key
     * @return string
     */
    public static function GetItemValueOrNull($value, $key) {}

    /**
     * Shortcut for calling ord($s[$i]) on a without any extra allocation.
     * @param \Pchp\Core\PhpValue $value
     * @param int $index
     * @return int
     */
    public static function GetItemOrdValue($value, $index) {}

    /**
     * @param \Pchp\Core\IPhpArray $array
     * @param \Pchp\Core\PhpValue $index
     * @return \System\Object
     */
    public static function EnsureItemObject($array, $index) {}

    /**
     * @param \Pchp\Core\IPhpArray $array
     * @param \Pchp\Core\PhpValue $index
     * @return \Pchp\Core\IPhpArray
     */
    public static function EnsureItemArray($array, $index) {}

    /**
     * @param \Pchp\Core\IPhpArray $array
     * @param \Pchp\Core\PhpValue $index
     * @param bool $quiet
     * @return \Pchp\Core\PhpAlias
     */
    public static function EnsureItemAlias($array, $index, $quiet) {}

    /**
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\PhpValue $index
     * @param bool $quiet
     * @return \Pchp\Core\PhpAlias
     */
    public static function EnsureItemAlias_Old($value, $index, $quiet = null) {}

    /**
     * @param \Pchp\Core\PhpArray $value
     * @param int $index
     * @return bool
     */
    public static function offsetExists($value, $index) {}

    /**
     * @param \System\RuntimeTypeHandle $caller
     * @param \System\Object $instance
     * @param \Pchp\Core\PhpValue $prop
     * @return bool
     */
    public static function PropertyExists($caller, $instance, $prop) {}

    /**
     * @param \System\RuntimeTypeHandle $caller
     * @param \System\Object $instance
     * @param \Pchp\Core\PhpValue $propertyName
     * @return \Pchp\Core\PhpValue
     */
    public static function PropertyGetValue($caller, $instance, $propertyName) {}

    /**
     * @param \System\RuntimeTypeHandle $caller
     * @param \System\Object $instance
     * @param \Pchp\Core\PhpValue $prop
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public static function PropertySetValue($caller, $instance, $prop, $value) {}

    /**
     * @param \System\RuntimeTypeHandle $caller
     * @param \System\Object $instance
     * @param \Pchp\Core\PhpValue $prop
     * @return void
     */
    public static function PropertyUnset($caller, $instance, $prop) {}

    /**
     * Gets  from a string or an object instance.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpValue $object String or object. Other value types cause an exception.
     * @return \Pchp\Core\Reflection\PhpTypeInfo Corresponding  descriptor. Cannot be null.
     */
    public static function TypeNameOrObjectToType($ctx, $object) {}

    /**
     * Resolves the runtime property by looking into runtime properties and eventually invoking the __get magic method.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $instance
     * @param string $propertyName
     * @param bool $quiet
     * @return \Pchp\Core\PhpValue
     */
    public static function RuntimePropertyGetValue($ctx, $instance, $propertyName, $quiet) {}

    /**
     * Gets  of self. Throws in case of self being used out of class context.
     * @param \System\RuntimeTypeHandle $self
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public static function GetSelf($self) {}

    /**
     * Gets  of self or null.
     * @param \System\RuntimeTypeHandle $self
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public static function GetSelfOrNull($self) {}

    /**
     * Gets  of parent. Throws in case of parent being used out of class context or within a parentless class.
     * @param \System\RuntimeTypeHandle $self
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public static function GetParent($self) {}

    /**
     * Gets  object enumerator.
     * @param \Iterator $it
     * @return \Pchp\Core\IPhpEnumerator Instance of the enumerator. Cannot be null.
     */
    public static function GetForeachEnumerator($it) {}

    /**
     * Gets PHP enumerator of NULL or empty value.
     * @return \Pchp\Core\IPhpEnumerator
     */
    public static function GetEmptyForeachEnumerator() {}

    /**
     * Gets enumerator of array entries. This is internal implementation that avoids allocations in common cases.
     * @param \Pchp\Core\PhpArray $array
     * @param bool $aliasedValue
     * @return \Pchp\Core\OrderedDictionary\FastEnumerator
     */
    public static function GetFastEnumerator($array, $aliasedValue) {}

    /**
     * Gets copy of given value.
     * @param \Pchp\Core\PhpValue $value
     * @return \Pchp\Core\PhpValue
     */
    public static function DeepCopy($value) {}

    /**
     * Performs clone operation on given object.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $value
     * @return \System\Object
     */
    public static function Clone($ctx, $value) {}

    /**
     * Performs memberwise clone of the object. Calling __clone eventually.
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $value
     * @return \System\Object
     */
    public static function CloneRaw($ctx, $value) {}

    /**
     * Every property of type  will be deeply copied inplace, including runtime fields. Calling __clone eventually.
     * @param \System\Object $value
     * @return \System\Object
     */
    public static function CloneInPlace($value) {}

    /**
     * Add values from , expecting it to be an array or . Implements spread operator ....
     * @param \Pchp\Core\PhpArray $array Target array object.
     * @param \Pchp\Core\PhpValue $spread , , or .
     * @return void
     */
    public static function AddRange($array, $spread) {}

    /**
     * @param string $name
     * @param \System\RuntimeMethodHandle $handle
     * @return \Pchp\Core\Reflection\RoutineInfo
     */
    public static function AnonymousRoutine($name, $handle) {}

    /**
     * Create  with specified anonymous function and used parameters.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpCallable $routine
     * @param \System\Object $this
     * @param \System\RuntimeTypeHandle $scope
     * @param \Pchp\Core\Reflection\PhpTypeInfo $statictype
     * @param \Pchp\Core\PhpArray $parameter
     * @param \Pchp\Core\PhpArray $static
     * @return \Closure
     */
    public static function BuildClosure($ctx, $routine, $this, $scope, $statictype, $parameter, $static) {}

    /**
     * @param \Closure $closure
     * @return \Pchp\Core\Context
     */
    public static function Context($closure) {}

    /**
     * Resolves late static bound type of closiure. Can be null reference.
     * @param \Closure $closure
     * @return \Pchp\Core\Reflection\PhpTypeInfo
     */
    public static function Static($closure) {}

    /**
     * @param \Closure $closure
     * @return \System\RuntimeTypeHandle
     */
    public static function Scope($closure) {}

    /**
     * @param \Closure $closure
     * @return \System\Object
     */
    public static function This($closure) {}

    /**
     * Gets internal  object invoked by the closure.
     * @param \Closure $closure
     * @return \Pchp\Core\IPhpCallable
     */
    public static function Callable($closure) {}

    /**
     * Create  with specified state machine function and parameters.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $locals
     * @param \Pchp\Core\PhpArray $tmpLocals
     * @param \GeneratorStateMachineDelegate $smmethod
     * @param \System\RuntimeMethodHandle $ownerhandle
     * @return \Generator
     */
    public static function BuildGenerator($ctx, $locals, $tmpLocals, $smmethod, $ownerhandle) {}

    /**
     * @param \Generator $g
     * @return int
     */
    public static function GetGeneratorState($g) {}

    /**
     * @param \Generator $g
     * @param int $newState
     * @return void
     */
    public static function SetGeneratorState($g, $newState) {}

    /**
     * In case generator has an exception, throws it. The current exception is then nullified.
     * @param \Generator $g
     * @return void
     */
    public static function HandleGeneratorException($g) {}

    /**
     * Set yielded value from generator where key is not specified.
     * @param \Generator $g
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public static function SetGeneratorCurrent($g, $value) {}

    /**
     * Sets yielded value from generator with key. This operator does not update auto-incremented Generator key.
     * @param \Generator $g
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\PhpValue $key
     * @return void
     */
    public static function SetGeneratorCurrentFrom($g, $value, $key) {}

    /**
     * @param \Generator $g
     * @return \Pchp\Core\PhpValue
     */
    public static function GetGeneratorSentItem($g) {}

    /**
     * @param \Generator $g
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public static function SetGeneratorReturnedValue($g, $value) {}

    /**
     * @param \Generator $g
     * @return \System\Object
     */
    public static function GetGeneratorThis($g) {}

    /**
     * @param \Generator $generator
     * @param \System\Object $this
     * @return \Generator
     */
    public static function SetGeneratorThis($generator, $this) {}

    /**
     * Resolves generator's static type.
     * @param \Generator $generator
     * @return \Pchp\Core\Reflection\PhpTypeInfo refering to the lazy static bound type. Cannot be null.
     */
    public static function GetGeneratorLazyStatic($generator) {}

    /**
     * @param \Generator $generator
     * @param \Pchp\Core\Reflection\PhpTypeInfo $static
     * @return \Generator
     */
    public static function SetGeneratorLazyStatic($generator, $static) {}

    /**
     * @param \Generator $g
     * @return \Pchp\Core\Context
     */
    public static function GetGeneratorContext($g) {}

    /**
     * @param \Generator $g
     * @return \GeneratorStateMachineDelegate
     */
    public static function GetGeneratorMethod($g) {}

    /**
     * @param \Generator $g
     * @return \System\Reflection\MethodInfo
     */
    public static function GetGeneratorOwnerMethod($g) {}

    /**
     * @param \Generator $g
     * @param \System\RuntimeTypeHandle $scope
     * @return \Generator
     */
    public static function SetGeneratorDynamicScope($g, $scope) {}

    /**
     * @param \Generator $g
     * @return \System\RuntimeTypeHandle
     */
    public static function GetGeneratorDynamicScope($g) {}

    /**
     * Performs dynamic code evaluation in given context.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $locals
     * @param \System\Object $this
     * @param \System\RuntimeTypeHandle $self
     * @param string $code
     * @param string $currentpath
     * @param int $line
     * @param int $column
     * @return \Pchp\Core\PhpValue Evaluated code return value.
     */
    public static function Eval($ctx, $locals, $this, $self, $code, $currentpath, $line, $column) {}

    /**
     * Normalizes path's slashes for the current platform.
     * @param string $value
     * @return string
     */
    public static function NormalizePath($value) {}

    /**
     * Creates an  from an instance method, binding the target to call the method on.
     * @param \System\Object $targetInstance
     * @param \Pchp\Core\Reflection\RoutineInfo $routine
     * @return \Pchp\Core\IPhpCallable
     */
    public static function BindTargetToMethod($targetInstance, $routine) {}

    /**
     * Echoes the value into the output.
     * @param \System\Object $value
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function Echo($value, $ctx) {}

}
