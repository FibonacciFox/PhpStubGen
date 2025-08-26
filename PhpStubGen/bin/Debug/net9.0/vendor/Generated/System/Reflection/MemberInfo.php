<?php
declare(strict_types=1);

namespace System\Reflection;

/**
 * Stub generated from .NET type System.Reflection.MemberInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class MemberInfo implements \System\Reflection\ICustomAttributeProvider
{
    /**
     * @var \System\Reflection\MemberTypes
     */
    public $MemberType;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var \System\Type
     */
    public $DeclaringType;

    /**
     * @var \System\Type
     */
    public $ReflectedType;

    /**
     * @var \System\Reflection\Module
     */
    public $Module;

    /**
     * @var bool
     */
    public $IsCollectible;

    /**
     * @var int
     */
    public $MetadataToken;

    /**
     * @method array GetCustomAttributes(\System\Type $attributeType, bool $inherit)
     */
    /**
     * @param \System\Reflection\MemberInfo $other
     * @return bool
     */
    public function HasSameMetadataDefinitionAs($other) {}

    /**
     * @param \System\Type $attributeType
     * @param bool $inherit
     * @return bool
     */
    public function IsDefined($attributeType, $inherit) {}

    /**
     * @param bool $inherit
     * @return array
     */
    public function GetCustomAttributes($inherit) {}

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
