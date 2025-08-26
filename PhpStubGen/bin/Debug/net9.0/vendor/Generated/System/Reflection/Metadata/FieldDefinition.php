<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.FieldDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FieldDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\FieldAttributes
     */
    public $Attributes;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $Signature;

    /**
     * @return \System\Reflection\Metadata\TypeDefinitionHandle
     */
    public function GetDeclaringType() {}

    /**
     * @return \System\Reflection\Metadata\ConstantHandle
     */
    public function GetDefaultValue() {}

    /**
     * @return int
     */
    public function GetRelativeVirtualAddress() {}

    /**
     * @return int
     */
    public function GetOffset() {}

    /**
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetMarshallingDescriptor() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
