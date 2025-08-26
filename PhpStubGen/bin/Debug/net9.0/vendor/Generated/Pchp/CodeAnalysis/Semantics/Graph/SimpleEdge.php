<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.SimpleEdge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents simple unconditional jump.
 */
class SimpleEdge extends \Pchp\CodeAnalysis\Semantics\Graph\Edge
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Target block.
     */
    public $Target;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Gets the target block if the simple edge.
     */
    public $NextBlock;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $target
     * @return \Pchp\CodeAnalysis\Semantics\Graph\SimpleEdge
     */
    public function Update($target) {}

}
