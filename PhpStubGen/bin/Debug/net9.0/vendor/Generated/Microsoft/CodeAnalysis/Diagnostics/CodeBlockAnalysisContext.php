<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.CodeBlockAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for a code block action or code block end action. A code block action or code block end action can use a  to report s about a code block.
 */
class CodeBlockAnalysisContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\SyntaxNode
     * Code block that is the subject of the analysis.
     */
    public $CodeBlock;

    /**
     * @var \Microsoft\CodeAnalysis\ISymbol
     * for which the code block provides a definition or value.
     */
    public $OwningSymbol;

    /**
     * @var \Microsoft\CodeAnalysis\SemanticModel
     * that can provide semantic information about the s in the code block.
     */
    public $SemanticModel;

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

}
