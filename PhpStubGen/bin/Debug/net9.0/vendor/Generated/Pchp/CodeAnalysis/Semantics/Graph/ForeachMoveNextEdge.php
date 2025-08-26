<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.ForeachMoveNextEdge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents foreach edge from enumeree invocation through MoveNext to body block or end.
 */
class ForeachMoveNextEdge extends \Pchp\CodeAnalysis\Semantics\Graph\Edge
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * Span of the move expression to emit sequence point of MoveNext operation.
     */
    public $MoveNextSpan;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Content of the foreach.
     */
    public $BodyBlock;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Block after the foreach.
     */
    public $NextBlock;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\ForeachEnumereeEdge
     * Reference to the edge defining the enumeree.
     */
    public $EnumereeEdge;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression
     * Variable to store key in (can be null).
     */
    public $KeyVariable;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression
     * Variable to store value in
     */
    public $ValueVariable;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $body
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $end
     * @param \Pchp\CodeAnalysis\Semantics\Graph\ForeachEnumereeEdge $enumereeEdge
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $keyVar
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $valueVar
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $moveSpan
     * @return \Pchp\CodeAnalysis\Semantics\Graph\ForeachMoveNextEdge
     */
    public function Update($body, $end, $enumereeEdge, $keyVar, $valueVar, $moveSpan) {}

}
