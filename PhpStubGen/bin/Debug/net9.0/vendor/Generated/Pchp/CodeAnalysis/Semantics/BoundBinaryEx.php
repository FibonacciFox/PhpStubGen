<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundBinaryEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundBinaryEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IBinaryOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind
     */
    public $OperatorKind;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $RequiresContext;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public $Operator;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Left;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Right;

    /**
     * @var bool
     */
    public $UsesOperatorMethod;

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $left
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $right
     * @param \Devsense\PHP\Syntax\Ast\Operations $op
     * @return \Pchp\CodeAnalysis\Semantics\BoundBinaryEx
     */
    public function Update($left, $right, $op) {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind
     */
    public function get_OperatorKind() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_LeftOperand() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_RightOperand() {}

    /**
     * @return bool
     */
    public function get_IsLifted() {}

    /**
     * @return bool
     */
    public function get_IsChecked() {}

    /**
     * @return bool
     */
    public function get_IsCompareText() {}

    /**
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function get_OperatorMethod() {}

}
