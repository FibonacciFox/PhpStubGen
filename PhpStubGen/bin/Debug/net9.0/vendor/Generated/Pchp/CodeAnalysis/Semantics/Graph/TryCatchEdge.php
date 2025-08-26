<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.TryCatchEdge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents try/catch/finally edge.
 */
class TryCatchEdge extends \Pchp\CodeAnalysis\Semantics\Graph\Edge
{
    /**
     * @var bool
     * Whether to emit catch and finally bodies outside the TryCatchFinally scope. This allows to branch inside catch or finally from outside, or branch outside of try without calling finally (required for yield and return functionality).
     */
    public $EmitCatchFinallyOutsideScope;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Where , catch blocks and  go to.
     */
    public $NextBlock;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Try block.
     */
    public $BodyBlock;

    /**
     * @var bool
     */
    public $IsTryCatch;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     */
    public $FinallyBlock;

    /**
     * @var int
     * Ordinal of the block after the try scope.
     */
    public $TryBlockScopeEnd;

}
