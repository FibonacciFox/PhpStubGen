<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.CodeIterationStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  statement, or a loop through a block of statements, using a test expression as a condition for continuing to loop.
 */
class CodeIterationStatement extends \System\CodeDom\CodeStatement
{
    /**
     * @var \System\CodeDom\CodeStatement
     * Gets or sets the loop initialization statement.
     */
    public $InitStatement;

    /**
     * @var \System\CodeDom\CodeExpression
     * Gets or sets the expression to test as the condition that continues the loop.
     */
    public $TestExpression;

    /**
     * @var \System\CodeDom\CodeStatement
     * Gets or sets the statement that is called after each loop cycle.
     */
    public $IncrementStatement;

    /**
     * @var \System\CodeDom\CodeStatementCollection
     * Gets the collection of statements to be executed within the loop.
     */
    public $Statements;

}
