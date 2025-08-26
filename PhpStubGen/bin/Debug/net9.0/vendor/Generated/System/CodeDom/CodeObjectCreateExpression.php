<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeObjectCreateExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression that creates a new instance of a type.
 */
class CodeObjectCreateExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the object to create.
     */
    public $CreateType;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets or sets the parameters to use in creating the object.
     */
    public $Parameters;

}
