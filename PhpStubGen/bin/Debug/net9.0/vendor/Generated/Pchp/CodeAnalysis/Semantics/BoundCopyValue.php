<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundCopyValue
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Deeply copies the expression's dereferenced value.
 */
class BoundCopyValue extends \Pchp\CodeAnalysis\Semantics\BoundExpression
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Expression;

    /**
     * @var bool
     */
    public $RequiresContext;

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

}
