<?php
declare(strict_types=1);

namespace System\Reflection;

/**
 * Stub generated from .NET type System.Reflection.EventInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class EventInfo extends \System\Reflection\MemberInfo
{
    /**
     * @var \System\Reflection\MemberTypes
     */
    public $MemberType;

    /**
     * @var \System\Reflection\EventAttributes
     */
    public $Attributes;

    /**
     * @var bool
     */
    public $IsSpecialName;

    /**
     * @var \System\Reflection\MethodInfo
     */
    public $AddMethod;

    /**
     * @var \System\Reflection\MethodInfo
     */
    public $RemoveMethod;

    /**
     * @var \System\Reflection\MethodInfo
     */
    public $RaiseMethod;

    /**
     * @var bool
     */
    public $IsMulticast;

    /**
     * @var \System\Type
     */
    public $EventHandlerType;

    /**
     * @method array GetOtherMethods(bool $nonPublic)
     * @method \System\Reflection\MethodInfo GetAddMethod(bool $nonPublic)
     * @method \System\Reflection\MethodInfo GetRemoveMethod(bool $nonPublic)
     * @method \System\Reflection\MethodInfo GetRaiseMethod(bool $nonPublic)
     */
    /**
     * @return array
     */
    public function GetOtherMethods() {}

    /**
     * @return \System\Reflection\MethodInfo
     */
    public function GetAddMethod() {}

    /**
     * @return \System\Reflection\MethodInfo
     */
    public function GetRemoveMethod() {}

    /**
     * @return \System\Reflection\MethodInfo
     */
    public function GetRaiseMethod() {}

    /**
     * @param \System\Object $target
     * @param \System\Delegate $handler
     * @return void
     */
    public function AddEventHandler($target, $handler) {}

    /**
     * @param \System\Object $target
     * @param \System\Delegate $handler
     * @return void
     */
    public function RemoveEventHandler($target, $handler) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
