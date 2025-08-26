<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.OperationBlockStartAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for an operation block start action. An operation block start action can use an  to register actions to be executed at any of: completion of semantic analysis of a method body or an expression appearing outside a method body, orcompletion of semantic analysis of an operation.
 */
abstract class OperationBlockStartAnalysisContext
{
    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * for which the  provides a definition or value.
     */
    public $OwningSymbol;

    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     * containing the .
     */
    public $Compilation;

    /**
     * @var \Microsoft\CodeAnalysis\Diagnostics\AnalyzerOptions
     * Options specified for the analysis.
     */
    public $Options;

    /**
     * @var \System\Threading\CancellationToken
     * Token to check for requested cancellation of the analysis.
     */
    public $CancellationToken;

    /**
     * Gets a  for a given  from this analysis context's .
     * @param \Microsoft\CodeAnalysis\IOperation $operationBlock Operation block.
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public function GetControlFlowGraph($operationBlock) {}

}
