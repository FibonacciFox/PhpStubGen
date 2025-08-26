<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundIncDecEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundIncDecEx extends \Pchp\CodeAnalysis\Semantics\BoundCompoundAssignEx implements \Microsoft\CodeAnalysis\Operations\IIncrementOrDecrementOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $IsIncrement;

    /**
     * @var bool
     */
    public $IsPostfix;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $target
     * @param bool $isIncrement
     * @param bool $isPostfix
     * @return \Pchp\CodeAnalysis\Semantics\BoundIncDecEx
     */
    public function Update($target, $isIncrement, $isPostfix) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return bool
     */
    public function get_IsPostfix() {}

    /**
     * @return bool
     */
    public function get_IsLifted() {}

    /**
     * @return bool
     */
    public function get_IsChecked() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Target() {}

    /**
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function get_OperatorMethod() {}

}
