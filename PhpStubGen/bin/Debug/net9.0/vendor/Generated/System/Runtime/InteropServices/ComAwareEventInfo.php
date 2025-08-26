<?php
declare(strict_types=1);

namespace System\Runtime\InteropServices;

/**
 * Stub generated from .NET type System.Runtime.InteropServices.ComAwareEventInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ComAwareEventInfo extends \System\Reflection\EventInfo
{
    /**
     * @var \System\Reflection\EventAttributes
     */
    public $Attributes;

    /**
     * @var \System\Type
     */
    public $DeclaringType;

    /**
     * @var int
     */
    public $MetadataToken;

    /**
     * @var \System\Reflection\Module
     */
    public $Module;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var \System\Type
     */
    public $ReflectedType;

    /**
     * @method array GetCustomAttributes(\System\Type $attributeType, bool $inherit)
     */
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
     * @param bool $nonPublic
     * @return \System\Reflection\MethodInfo
     */
    public function GetAddMethod($nonPublic) {}

    /**
     * @param bool $nonPublic
     * @return array
     */
    public function GetOtherMethods($nonPublic) {}

    /**
     * @param bool $nonPublic
     * @return \System\Reflection\MethodInfo
     */
    public function GetRaiseMethod($nonPublic) {}

    /**
     * @param bool $nonPublic
     * @return \System\Reflection\MethodInfo
     */
    public function GetRemoveMethod($nonPublic) {}

    /**
     * @param bool $inherit
     * @return array
     */
    public function GetCustomAttributes($inherit) {}

    /**
     * @param \System\Type $attributeType
     * @param bool $inherit
     * @return bool
     */
    public function IsDefined($attributeType, $inherit) {}

}
