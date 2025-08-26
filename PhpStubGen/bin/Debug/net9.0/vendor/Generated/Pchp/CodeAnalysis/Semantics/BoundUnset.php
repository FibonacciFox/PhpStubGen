<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundUnset
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundUnset extends \Pchp\CodeAnalysis\Semantics\BoundStatement
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression
     * Reference to be unset.
     */
    public $Variable;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $variable
     * @return \Pchp\CodeAnalysis\Semantics\BoundUnset
     */
    public function Update($variable) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
