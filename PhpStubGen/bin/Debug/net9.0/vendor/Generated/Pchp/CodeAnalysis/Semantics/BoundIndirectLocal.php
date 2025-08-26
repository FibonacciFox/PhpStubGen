<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundIndirectLocal
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundIndirectLocal extends \Pchp\CodeAnalysis\Semantics\BoundVariable implements \Microsoft\CodeAnalysis\Operations\IVariableDeclaratorOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $NameExpression;

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\ILocalSymbol
     */
    public function get_Symbol() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\IVariableInitializerOperation
     */
    public function get_Initializer() {}

}
