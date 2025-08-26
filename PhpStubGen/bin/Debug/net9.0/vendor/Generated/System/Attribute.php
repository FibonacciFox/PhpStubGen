<?php
declare(strict_types=1);

namespace System;

/**
 * Stub generated from .NET type System.Attribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Attribute
{
    /**
     * @var \System\Object
     */
    public $TypeId;

    /**
     * @method array GetCustomAttributes(\System\Reflection\MemberInfo $element, \System\Type $attributeType)
     * @method array GetCustomAttributes(\System\Reflection\MemberInfo $element, \System\Type $attributeType, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\MemberInfo $element, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\ParameterInfo $element)
     * @method array GetCustomAttributes(\System\Reflection\ParameterInfo $element, \System\Type $attributeType)
     * @method array GetCustomAttributes(\System\Reflection\ParameterInfo $element, \System\Type $attributeType, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\ParameterInfo $element, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\Module $element, \System\Type $attributeType)
     * @method array GetCustomAttributes(\System\Reflection\Module $element)
     * @method array GetCustomAttributes(\System\Reflection\Module $element, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\Module $element, \System\Type $attributeType, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\Assembly $element, \System\Type $attributeType)
     * @method array GetCustomAttributes(\System\Reflection\Assembly $element, \System\Type $attributeType, bool $inherit)
     * @method array GetCustomAttributes(\System\Reflection\Assembly $element)
     * @method array GetCustomAttributes(\System\Reflection\Assembly $element, bool $inherit)
     * @method bool IsDefined(\System\Reflection\MemberInfo $element, \System\Type $attributeType, bool $inherit)
     * @method bool IsDefined(\System\Reflection\ParameterInfo $element, \System\Type $attributeType)
     * @method bool IsDefined(\System\Reflection\ParameterInfo $element, \System\Type $attributeType, bool $inherit)
     * @method bool IsDefined(\System\Reflection\Module $element, \System\Type $attributeType)
     * @method bool IsDefined(\System\Reflection\Module $element, \System\Type $attributeType, bool $inherit)
     * @method bool IsDefined(\System\Reflection\Assembly $element, \System\Type $attributeType)
     * @method bool IsDefined(\System\Reflection\Assembly $element, \System\Type $attributeType, bool $inherit)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\MemberInfo $element, \System\Type $attributeType, bool $inherit)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\ParameterInfo $element, \System\Type $attributeType)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\ParameterInfo $element, \System\Type $attributeType, bool $inherit)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\Module $element, \System\Type $attributeType)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\Module $element, \System\Type $attributeType, bool $inherit)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\Assembly $element, \System\Type $attributeType)
     * @method \System\Attribute GetCustomAttribute(\System\Reflection\Assembly $element, \System\Type $attributeType, bool $inherit)
     */
    /**
     * @param \System\Reflection\MemberInfo $element
     * @return array
     */
    public static function GetCustomAttributes($element) {}

    /**
     * @param \System\Reflection\MemberInfo $element
     * @param \System\Type $attributeType
     * @return bool
     */
    public static function IsDefined($element, $attributeType) {}

    /**
     * @param \System\Reflection\MemberInfo $element
     * @param \System\Type $attributeType
     * @return \System\Attribute
     */
    public static function GetCustomAttribute($element, $attributeType) {}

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
     * @param \System\Object $obj
     * @return bool
     */
    public function Match($obj) {}

    /**
     * @return bool
     */
    public function IsDefaultAttribute() {}

}
