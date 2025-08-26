<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.TypeDefinition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TypeDefinition extends \System\ValueType
{
    /**
     * @var \System\Reflection\TypeAttributes
     */
    public $Attributes;

    /**
     * @var bool
     */
    public $IsNested;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Name;

    /**
     * @var \System\Reflection\Metadata\StringHandle
     */
    public $Namespace;

    /**
     * @var \System\Reflection\Metadata\NamespaceDefinitionHandle
     */
    public $NamespaceDefinition;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $BaseType;

    /**
     * @return \System\Reflection\Metadata\TypeLayout
     */
    public function GetLayout() {}

    /**
     * @return \System\Reflection\Metadata\TypeDefinitionHandle
     */
    public function GetDeclaringType() {}

    /**
     * @return \System\Reflection\Metadata\GenericParameterHandleCollection
     */
    public function GetGenericParameters() {}

    /**
     * @return \System\Reflection\Metadata\MethodDefinitionHandleCollection
     */
    public function GetMethods() {}

    /**
     * @return \System\Reflection\Metadata\FieldDefinitionHandleCollection
     */
    public function GetFields() {}

    /**
     * @return \System\Reflection\Metadata\PropertyDefinitionHandleCollection
     */
    public function GetProperties() {}

    /**
     * @return \System\Reflection\Metadata\EventDefinitionHandleCollection
     */
    public function GetEvents() {}

    /**
     * @return \System\Reflection\Metadata\MethodImplementationHandleCollection
     */
    public function GetMethodImplementations() {}

    /**
     * @return \System\Reflection\Metadata\InterfaceImplementationHandleCollection
     */
    public function GetInterfaceImplementations() {}

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

    /**
     * @return \System\Reflection\Metadata\DeclarativeSecurityAttributeHandleCollection
     */
    public function GetDeclarativeSecurityAttributes() {}

}
