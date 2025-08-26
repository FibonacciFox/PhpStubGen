<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeVariableDeclarationStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a variable declaration.
 */
class CodeVariableDeclarationStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the initialization expression for the variable.
     */
    public $InitExpression;

    /**
     * @var string
     * Gets or sets the name of the variable.
     */
    public $Name;

    /**
     * @var \System\CodeDom\CodeTypeReference
     * Gets or sets the data type of the variable.
     */
    public $Type;

}
