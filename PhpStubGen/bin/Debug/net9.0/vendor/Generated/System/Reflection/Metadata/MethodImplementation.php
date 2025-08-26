<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.MethodImplementation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MethodImplementation extends \System\ValueType
{
    /**
     * @var \System\Reflection\Metadata\TypeDefinitionHandle
     */
    public $Type;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $MethodBody;

    /**
     * @var \System\Reflection\Metadata\EntityHandle
     */
    public $MethodDeclaration;

    /**
     * @return \System\Reflection\Metadata\CustomAttributeHandleCollection
     */
    public function GetCustomAttributes() {}

}
