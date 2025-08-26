<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeConditionStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a conditional branch statement, typically represented as an  statement.
 */
class CodeConditionStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression to evaluate  or .
     */
    public $Condition;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the collection of statements to execute if the conditional expression evaluates to .
     */
    public $TrueStatements;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the collection of statements to execute if the conditional expression evaluates to .
     */
    public $FalseStatements;

}
