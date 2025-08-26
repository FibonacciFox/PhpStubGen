<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeParameterDeclarationExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a parameter declaration for a method, property, or constructor.
 */
class CodeParameterDeclarationExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeAttributeDeclarationCollection
     * Gets or sets the custom attributes for the parameter declaration.
     */
    public $CustomAttributes;

    /**
     * @var \System\CodeDom\FieldDirection
     * Gets or sets the direction of the field.
     */
    public $Direction;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the type of the parameter.
     */
    public $Type;

    /**
     * @var string
     * Gets or sets the name of the parameter.
     */
    public $Name;

}
