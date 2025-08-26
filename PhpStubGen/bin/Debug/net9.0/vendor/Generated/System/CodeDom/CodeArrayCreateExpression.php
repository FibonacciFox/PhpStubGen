<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeArrayCreateExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression that creates an array.
 */
class CodeArrayCreateExpression extends \System\CodeDom\CodeExpression
{
    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the type of array to create.
     */
    public $CreateType;

    /**
     * @var \System\CodeDom\CodeExpressionCollection
     * Gets the initializers with which to initialize the array.
     */
    public $Initializers;

    /**
     * @var int
     * Gets or sets the number of indexes in the array.
     */
    public $Size;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression that indicates the size of the array.
     */
    public $SizeExpression;

}
