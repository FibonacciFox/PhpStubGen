<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.Delegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Delegate implements \System\ICloneable, \System\Runtime\Serialization\ISerializable
{
    /**
     * @var \System\Object
     */
    public $Target;

    /**
     * @var bool
     */
    public $HasSingleTarget;

    /**
     * @var \System\Reflection\MethodInfo
     */
    public $Method;

    /**
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Object $target, string $method, bool $ignoreCase, bool $throwOnBindFailure)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Type $target, string $method, bool $ignoreCase, bool $throwOnBindFailure)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Reflection\MethodInfo $method, bool $throwOnBindFailure)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Object $firstArgument, \System\Reflection\MethodInfo $method, bool $throwOnBindFailure)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Object $firstArgument, \System\Reflection\MethodInfo $method)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Object $target, string $method)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Object $target, string $method, bool $ignoreCase)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Type $target, string $method)
     * @method \System\Delegate CreateDelegate(\System\Type $type, \System\Type $target, string $method, bool $ignoreCase)
     * @method \System\Delegate Combine(\System\Delegate $a, \System\Delegate $b)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Type $type
     * @param \System\Reflection\MethodInfo $method
     * @return \System\Delegate
     */
    public static function CreateDelegate($type, $method) {}

    /**
     * @return \System\Object
     */
    public function Clone() {}

    /**
     * @param array $delegates
     * @return \System\Delegate
     */
    public static function Combine($delegates) {}

    /**
     * @return array
     */
    public function GetInvocationList() {}

    /**
     * @param array $args
     * @return \System\Object
     */
    public function DynamicInvoke($args) {}

    /**
     * @param \System\Runtime\Serialization\SerializationInfo $info
     * @param \System\Runtime\Serialization\StreamingContext $context
     * @return void
     */
    public function GetObjectData($info, $context) {}

    /**
     * @param \System\Delegate $source
     * @param \System\Delegate $value
     * @return \System\Delegate
     */
    public static function Remove($source, $value) {}

    /**
     * @param \System\Delegate $source
     * @param \System\Delegate $value
     * @return \System\Delegate
     */
    public static function RemoveAll($source, $value) {}

}
