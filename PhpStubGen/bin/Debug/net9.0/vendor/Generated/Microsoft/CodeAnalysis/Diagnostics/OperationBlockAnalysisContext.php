<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.OperationBlockAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for an operation block action or operation block end action. An operation block action or operation block end action can use an  to report s about an operation block.
 */
class OperationBlockAnalysisContext extends \System\ValueType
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
     * Report a  about a code block.
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic to be reported.
     * @return void
     */
    public function ReportDiagnostic($diagnostic) {}

    /**
     * Gets a  for a given  from this analysis context's .
     * @param \Microsoft\CodeAnalysis\IOperation $operationBlock Operation block.
     * @return \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowGraph
     */
    public function GetControlFlowGraph($operationBlock) {}

}
