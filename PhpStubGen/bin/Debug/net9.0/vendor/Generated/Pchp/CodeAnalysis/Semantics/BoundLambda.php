<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundLambda
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Anonymous function expression.
 */
class BoundLambda extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IAnonymousFunctionOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\Operations\IBlockOperation
     */
    public $Body;

    /**
     * @var \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public $Signature;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function get_Symbol() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\IBlockOperation
     */
    public function get_Body() {}

}
