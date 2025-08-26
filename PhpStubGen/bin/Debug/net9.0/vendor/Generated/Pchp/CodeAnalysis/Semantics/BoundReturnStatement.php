<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundReturnStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * return optional;
 */
class BoundReturnStatement extends \Pchp\CodeAnalysis\Semantics\BoundStatement implements \Microsoft\CodeAnalysis\Operations\IReturnOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Returned;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $returned
     * @return \Pchp\CodeAnalysis\Semantics\BoundReturnStatement
     */
    public function Update($returned) {}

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
