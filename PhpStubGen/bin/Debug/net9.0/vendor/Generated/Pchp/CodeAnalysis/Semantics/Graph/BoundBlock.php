<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.BoundBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents control flow block.
 */
class BoundBlock extends \Pchp\CodeAnalysis\Semantics\BoundStatement implements \Microsoft\CodeAnalysis\Operations\IBlockOperation
{
    /**
     * @var int
     * Tag used for graph algorithms.
     */
    public $Tag;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\Edge
     * Gets edge pointing out of this block.
     */
    public $NextEdge;

    /**
     * @var int
     * Gets block topological index. Index is unique within the graph.
     */
    public $Ordinal;

    /**
     * @var bool
     * Gets value indicating the block is unreachable.
     */
    public $IsDead;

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
