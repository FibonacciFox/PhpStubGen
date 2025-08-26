<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundInstanceOfEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundInstanceOfEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IIsTypeOperation
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * The value to be checked.
     */
    public $Operand;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     * The type.
     */
    public $AsType;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $operand
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $tref
     * @return \Pchp\CodeAnalysis\Semantics\BoundInstanceOfEx
     */
    public function Update($operand, $tref) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_ValueOperand() {}

    /**
     * @return \Microsoft\CodeAnalysis\ITypeSymbol
     */
    public function get_TypeOperand() {}

    /**
     * @return bool
     */
    public function get_IsNegated() {}

}
