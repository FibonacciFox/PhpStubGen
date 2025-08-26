<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.SyntaxNodeAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for a syntax node action. A syntax node action can use a  to report s for a .
 */
class SyntaxNodeAnalysisContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\SyntaxNode
     * that is the subject of the analysis.
     */
    public $Node;

    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * for the declaration containing the syntax node.
     */
    public $ContainingSymbol;

    /**
     * @var \Microsoft\CodeAnalysis\SemanticModel
     * that can provide semantic information about the .
     */
    public $SemanticModel;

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

}
