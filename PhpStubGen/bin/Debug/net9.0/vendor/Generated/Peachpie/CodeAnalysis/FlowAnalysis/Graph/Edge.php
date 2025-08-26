<?php
declare(strict_types=1);

namespace Peachpie\CodeAnalysis\FlowAnalysis\Graph;

/**
 * Stub generated from .NET type Peachpie.CodeAnalysis.FlowAnalysis.Graph.CallGraph.Edge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Edge
{
    /**
     * @var \Pchp\CodeAnalysis\Symbols\SourceRoutineSymbol
     */
    public $Caller;

    /**
     * @var \Pchp\CodeAnalysis\Symbols\SourceRoutineSymbol
     */
    public $Callee;

    /**
     * @var \Peachpie\CodeAnalysis\FlowAnalysis\Graph\CallSite
     */
    public $CallSite;

}
