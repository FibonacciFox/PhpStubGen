<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.SuppressionAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for suppressing analyzer and/or compiler non-error diagnostics reported for the compilation.
 */
class SuppressionAnalysisContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     * for the context.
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
     * Report a  for a reported diagnostic.
     * @param \Microsoft\CodeAnalysis\Diagnostics\Suppression $suppression
     * @return void
     */
    public function ReportSuppression($suppression) {}

    /**
     * Gets a  for the given , which is shared across all analyzers.
     * @param \Microsoft\CodeAnalysis\SyntaxTree $syntaxTree
     * @return \Microsoft\CodeAnalysis\SemanticModel
     */
    public function GetSemanticModel($syntaxTree) {}

}
