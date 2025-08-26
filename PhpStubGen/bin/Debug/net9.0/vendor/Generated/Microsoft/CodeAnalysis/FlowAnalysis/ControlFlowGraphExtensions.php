<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.ControlFlowGraphExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ControlFlowGraphExtensions
{
    /**
     * Gets or creates a control flow graph for the given  defined in the given  or any of it's parent control flow graphs.
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph $controlFlowGraph
     * @param \Microsoft\CodeAnalysis\IMethodSymbol $localFunction
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public static function GetLocalFunctionControlFlowGraphInScope($controlFlowGraph, $localFunction, $cancellationToken = null) {}

    /**
     * Gets or creates a control flow graph for the given  defined in the given  or any of it's parent control flow graphs.
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph $controlFlowGraph
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IFlowAnonymousFunctionOperation $anonymousFunction
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public static function GetAnonymousFunctionControlFlowGraphInScope($controlFlowGraph, $anonymousFunction, $cancellationToken = null) {}

}
