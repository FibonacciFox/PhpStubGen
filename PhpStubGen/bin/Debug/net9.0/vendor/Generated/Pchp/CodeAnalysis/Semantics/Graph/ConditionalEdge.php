<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.ConditionalEdge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Conditional edge.
 */
class ConditionalEdge extends \Pchp\CodeAnalysis\Semantics\Graph\Edge
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     */
    public $NextBlock;

    /**
     * @var bool
     * Gets a value indicating the condition within a loop construct.
     */
    public $IsLoop;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Target true block.
     */
    public $TrueTarget;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Target false block.
     */
    public $FalseTarget;

    /**
     * @var bool
     */
    public $IsConditional;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Condition;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $true
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $false
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $cond
     * @return \Pchp\CodeAnalysis\Semantics\Graph\ConditionalEdge
     */
    public function Update($true, $false, $cond) {}

}
