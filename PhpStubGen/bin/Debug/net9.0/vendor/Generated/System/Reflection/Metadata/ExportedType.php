<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.ExportedType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExportedType extends \System\ValueType
{
    /**
     * @var \System\Reflection\TypeAttributes
     */
    public $Attributes;

    /**
     * @var bool
     */
    public $IsForwarder;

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
    public $Implementation;

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
