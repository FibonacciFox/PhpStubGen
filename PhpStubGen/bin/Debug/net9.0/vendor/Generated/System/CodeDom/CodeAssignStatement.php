<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeAssignStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a simple assignment statement.
 */
class CodeAssignStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression representing the object or reference to assign to.
     */
    public $Left;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression representing the object or reference to assign.
     */
    public $Right;

}
