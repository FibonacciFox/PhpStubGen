<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.DiagnosticAnalyzer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base type for diagnostic analyzers.
 */
abstract class DiagnosticAnalyzer
{
    /**
     * Called once at session start to register actions in the analysis context.
     * @param \Microsoft\CodeAnalysis\Diagnostics\AnalysisContext $context
     * @return void
     */
    public function Initialize($context) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
