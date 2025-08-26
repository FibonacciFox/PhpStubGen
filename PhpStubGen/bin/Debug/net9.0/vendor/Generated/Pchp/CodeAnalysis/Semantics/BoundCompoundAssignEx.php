<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundCompoundAssignEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundCompoundAssignEx extends \Pchp\CodeAnalysis\Semantics\BoundAssignEx implements \Microsoft\CodeAnalysis\Operations\ICompoundAssignmentOperation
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
     * @var \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public $OperatorMethod;

    /**
     * @var bool
     */
    public $UsesOperatorMethod;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $target
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $value
     * @param \Devsense\PHP\Syntax\Ast\Operations $op
     * @return \Pchp\CodeAnalysis\Semantics\BoundCompoundAssignEx
     */
    public function Update($target, $value, $op) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function get_InConversion() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function get_OutConversion() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind
     */
    public function get_OperatorKind() {}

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
