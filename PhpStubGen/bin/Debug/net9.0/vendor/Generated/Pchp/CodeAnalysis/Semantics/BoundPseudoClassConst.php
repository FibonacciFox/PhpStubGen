<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundPseudoClassConst
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundPseudoClassConst extends \Pchp\CodeAnalysis\Semantics\BoundExpression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\PseudoClassConstUse\Types
     */
    public $ConstType;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     */
    public $TargetType;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\IBoundTypeRef $targetType
     * @param \Devsense\PHP\Syntax\Ast\PseudoClassConstUse\Types $type
     * @return \Pchp\CodeAnalysis\Semantics\BoundPseudoClassConst
     */
    public function Update($targetType, $type) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
