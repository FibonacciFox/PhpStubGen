<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.ControlFlowGraph
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Control flow graph representation for a given executable code block . This graph contains a set of s, with an entry block, zero or more intermediate basic blocks and an exit block. Each basic block contains zero or more  and explicit (s) to other basic block(s).
 */
class ControlFlowGraph
{
    /**
     * @var \Microsoft\CodeAnalysis\IOperation
     * Original operation, representing an executable code block, from which this control flow graph was generated. Note that  in the control flow graph are not in the same operation tree as the original operation.
     */
    public $OriginalOperation;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     * Optional parent control flow graph for this graph. Non-null for a control flow graph generated for a local function or a lambda. Null otherwise.
     */
    public $Parent;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowRegion
     * Root () region for the graph.
     */
    public $Root;

    /**
     * @method \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph Create(\Microsoft\CodeAnalysis\SyntaxNode $node, \Microsoft\CodeAnalysis\SemanticModel $semanticModel, \System\Threading\CancellationToken $cancellationToken)
     * @method \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph Create(\Microsoft\CodeAnalysis\Operations\IFieldInitializerOperation $initializer, \System\Threading\CancellationToken $cancellationToken)
     * @method \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph Create(\Microsoft\CodeAnalysis\Operations\IPropertyInitializerOperation $initializer, \System\Threading\CancellationToken $cancellationToken)
     * @method \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph Create(\Microsoft\CodeAnalysis\Operations\IParameterInitializerOperation $initializer, \System\Threading\CancellationToken $cancellationToken)
     * @method \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph Create(\Microsoft\CodeAnalysis\Operations\IConstructorBodyOperation $constructorBody, \System\Threading\CancellationToken $cancellationToken)
     * @method \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph Create(\Microsoft\CodeAnalysis\Operations\IMethodBodyOperation $methodBody, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * Creates a  for the given executable code block .
     * @param \Microsoft\CodeAnalysis\Operations\IBlockOperation $body Root operation block, which must have a null parent.
     * @param \System\Threading\CancellationToken $cancellationToken Optional cancellation token.
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public static function Create($body, $cancellationToken = null) {}

    /**
     * Creates a control flow graph for the given .
     * @param \Microsoft\CodeAnalysis\IMethodSymbol $localFunction
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public function GetLocalFunctionControlFlowGraph($localFunction, $cancellationToken = null) {}

    /**
     * Creates a control flow graph for the given .
     * @param \Microsoft\CodeAnalysis\FlowAnalysis\IFlowAnonymousFunctionOperation $anonymousFunction
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public function GetAnonymousFunctionControlFlowGraph($anonymousFunction, $cancellationToken = null) {}

}
