<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundConditionalEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundConditionalEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IConditionalOperation
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Condition;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $IfFalse;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $IfTrue;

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
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $condition
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $ifTrue
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $ifFalse
     * @return \Pchp\CodeAnalysis\Semantics\BoundConditionalEx
     */
    public function Update($condition, $ifTrue, $ifFalse) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Condition() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_WhenTrue() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_WhenFalse() {}

    /**
     * @return bool
     */
    public function get_IsRef() {}

}
