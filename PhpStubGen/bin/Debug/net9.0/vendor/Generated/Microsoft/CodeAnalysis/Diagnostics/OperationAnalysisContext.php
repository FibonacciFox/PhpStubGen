<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.OperationAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for an operation action. An operation action can use an  to report s for an .
 */
class OperationAnalysisContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\IOperation
     * that is the subject of the analysis.
     */
    public $Operation;

    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * for the declaration containing the operation.
     */
    public $ContainingSymbol;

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
     * Report a  about a .
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic to be reported.
     * @return void
     */
    public function ReportDiagnostic($diagnostic) {}

    /**
     * Gets a  for the operation block containing the .
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public function GetControlFlowGraph() {}

}
