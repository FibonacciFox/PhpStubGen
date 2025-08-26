<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundIsSetEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundIsSetEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @var bool
     */
    public $RequiresContext;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression
     * Reference to be checked if it is set.
     */
    public $VarReference;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $varref
     * @return \Pchp\CodeAnalysis\Semantics\BoundIsSetEx
     */
    public function Update($varref) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
