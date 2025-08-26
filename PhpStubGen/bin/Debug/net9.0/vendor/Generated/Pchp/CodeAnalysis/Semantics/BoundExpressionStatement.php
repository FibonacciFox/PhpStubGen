<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundExpressionStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an expression statement.
 */
class BoundExpressionStatement extends \Pchp\CodeAnalysis\Semantics\BoundStatement implements \Microsoft\CodeAnalysis\Operations\IExpressionStatementOperation
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * Expression of the statement.
     */
    public $Expression;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $expression
     * @return \Pchp\CodeAnalysis\Semantics\BoundExpressionStatement
     */
    public function Update($expression) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Operation() {}

}
