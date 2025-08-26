<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.Parameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Parameter extends \System\ValueType
{
    /**
     * @var \System\Reflection\ParameterAttributes
     */
    public $Attributes;

    /**
     * @var int
     */
    public $SequenceNumber;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @return \System\Reflection\Metadata\ConstantHandle
     */
    public function GetDefaultValue() {}

    /**
     * @return \System\Reflection\Metadata\BlobHandle
     */
    public function GetMarshallingDescriptor() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
