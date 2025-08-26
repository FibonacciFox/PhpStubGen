<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundAssignEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundAssignEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\ISimpleAssignmentOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression
     */
    public $Target;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Value;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $target
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $value
     * @return \Pchp\CodeAnalysis\Semantics\BoundAssignEx
     */
    public function Update($target, $value) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return bool
     */
    public function get_IsRef() {}

}
