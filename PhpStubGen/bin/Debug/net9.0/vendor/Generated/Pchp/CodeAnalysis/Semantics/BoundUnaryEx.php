<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundUnaryEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundUnaryEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IUnaryOperation
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Operand;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $RequiresContext;

    /**
     * @var \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public $OperatorMethod;

    /**
     * @var bool
     */
    public $UsesOperatorMethod;

    /**
     * @var \Microsoft\CodeAnalysis\Operations\UnaryOperatorKind
     */
    public $OperatorKind;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $operand
     * @param \Devsense\PHP\Syntax\Ast\Operations $op
     * @return \Pchp\CodeAnalysis\Semantics\BoundUnaryEx
     */
    public function Update($operand, $op) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\UnaryOperatorKind
     */
    public function get_OperatorKind() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Operand() {}

    /**
     * @return bool
     */
    public function get_IsLifted() {}

    /**
     * @return bool
     */
    public function get_IsChecked() {}

    /**
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function get_OperatorMethod() {}

}
