<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundYieldFromEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a return from `yield from` expression. That is the value returned from eventual `Generator` being yielded from.
 */
class BoundYieldFromEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Operand;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $expression
     * @return \Pchp\CodeAnalysis\Semantics\BoundYieldFromEx
     */
    public function Update($expression) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
