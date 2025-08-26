<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundYieldStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents yield return and continuation.
 */
class BoundYieldStatement extends \Pchp\CodeAnalysis\Semantics\BoundStatement implements \Microsoft\CodeAnalysis\Operations\IReturnOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $YieldedValue;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $YieldedKey;

    /**
     * @var int
     * The yield expression unique ordinal value within the routine. Indexed from one.
     */
    public $YieldIndex;

    /**
     * @var bool
     * Gets value indicating the `yield` is a part of `yield from` semantics. In result, keys yielded by this statement do not update Generator auto-incremented keys.
     */
    public $IsYieldFrom;

    /**
     * @param int $index
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $valueExpression
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $keyExpression
     * @return \Pchp\CodeAnalysis\Semantics\BoundYieldStatement
     */
    public function Update($index, $valueExpression, $keyExpression) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_ReturnedValue() {}

}
