<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MethodDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\BlobHandle
     */
    public $Signature;

    /**
     * @var int
     */
    public $RelativeVirtualAddress;

    /**
     * @var \System\Reflection\MethodAttributes
     */
    public $Attributes;

    /**
     * @var \System\Reflection\MethodImplAttributes
     */
    public $ImplAttributes;

    /**
     * @return \System\Reflection\Metadata\TypeDefinitionHandle
     */
    public function GetDeclaringType() {}

    /**
     * @return \System\Reflection\Metadata\ParameterHandleCollection
     */
    public function GetParameters() {}

    /**
     * @return \System\Reflection\Metadata\GenericParameterHandleCollection
     */
    public function GetGenericParameters() {}

    /**
     * @return \System\Reflection\Metadata\MethodImport
     */
    public function GetImport() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

    /**
     * @return \System\Reflection\Metadata\DeclarativeSecurityAttributeHandleCollection
     */
    public function GetDeclarativeSecurityAttributes() {}

}
