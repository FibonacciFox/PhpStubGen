<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.SemanticModelAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for a semantic model action. A semantic model action operates on the  of a code document, and can use a  to report s about the model.
 */
class SemanticModelAnalysisContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\SemanticModel
     * that is the subject of the analysis.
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
     * Report a  about a .
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic to be reported.
     * @return void
     */
    public function ReportDiagnostic($diagnostic) {}

}
