<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.DiagnosticSuppressor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base type for diagnostic suppressors that can programmatically suppress analyzer and/or compiler non-error diagnostics.
 */
abstract class DiagnosticSuppressor extends \Microsoft\CodeAnalysis\Diagnostics\DiagnosticAnalyzer
{
    /**
     * @param \Microsoft\CodeAnalysis\Diagnostics\AnalysisContext $context
     * @return void
     */
    public function Initialize($context) {}

    /**
     * Suppress analyzer and/or compiler non-error diagnostics reported for the compilation. This may be a subset of the full set of reported diagnostics, as an optimization for supporting incremental and partial analysis scenarios. A diagnostic is considered suppressible by a DiagnosticSuppressor if *all* of the following conditions are met: 1. Diagnostic is not already suppressed in source via pragma/suppress message attribute. 2. Diagnostic's  is not . 3. Diagnostic is not tagged with  custom tag.
     * @param \Microsoft\CodeAnalysis\Diagnostics\SuppressionAnalysisContext $context
     * @return void
     */
    public function ReportSuppressions($context) {}

}
