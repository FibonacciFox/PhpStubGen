<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.GenericParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GenericParameter extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $Parent;

    /**
     * @var \System\Reflection\GenericParameterAttributes
     */
    public $Attributes;

    /**
     * @var int
     */
    public $Index;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @return \System\Reflection\Metadata\GenericParameterConstraintHandleCollection
     */
    public function GetConstraints() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
