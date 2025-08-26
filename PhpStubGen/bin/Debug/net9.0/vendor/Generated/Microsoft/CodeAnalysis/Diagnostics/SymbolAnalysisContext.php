<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.SymbolAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for a symbol action. A symbol action can use a  to report s about an .
 */
class SymbolAnalysisContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * that is the subject of the analysis.
     */
    public $Symbol;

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
     * Report a  about an .
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic to be reported.
     * @return void
     */
    public function ReportDiagnostic($diagnostic) {}

}
