<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeTypeParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type parameter of a generic type or method.
 */
class CodeTypeParameter extends \System\CodeDom\CodeObject
{
    /**
     * @var string
     * Gets or sets the name of the type parameter.
     */
    public $Name;

    /**
     * @var \System\CodeDom\CodeTypeReferenceCollection
     * Gets the constraints for the type parameter.
     */
    public $Constraints;

    /**
     * @var \System\CodeDom\CodeAttributeDeclarationCollection
     * Gets the custom attributes of the type parameter.
     */
    public $CustomAttributes;

    /**
     * @var bool
     * Gets or sets a value indicating whether the type parameter has a constructor constraint.
     */
    public $HasConstructorConstraint;

}
