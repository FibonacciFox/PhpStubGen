<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundOffsetExists
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundOffsetExists extends \Pchp\CodeAnalysis\Semantics\BoundExpression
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
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * The array.
     */
    public $Receiver;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * The index.
     */
    public $Index;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $receiver
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $index
     * @return \Pchp\CodeAnalysis\Semantics\BoundOffsetExists
     */
    public function Update($receiver, $index) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
