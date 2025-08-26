<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundPseudoConst
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundPseudoConst extends \Pchp\CodeAnalysis\Semantics\BoundExpression
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundPseudoConst\Types
     */
    public $ConstType;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundPseudoConst\Types $type
     * @return \Pchp\CodeAnalysis\Semantics\BoundPseudoConst
     */
    public function Update($type) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
