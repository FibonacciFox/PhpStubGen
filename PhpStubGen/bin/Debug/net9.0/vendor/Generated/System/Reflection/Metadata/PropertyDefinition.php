<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.PropertyDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PropertyDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\PropertyAttributes
     */
    public $Attributes;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $Signature;

    /**
     * @return \System\Reflection\Metadata\ConstantHandle
     */
    public function GetDefaultValue() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

    /**
     * @return \System\Reflection\Metadata\PropertyAccessors
     */
    public function GetAccessors() {}

}
