<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.CompilationWithAnalyzersOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options to configure analyzer execution within .
 */
class CompilationWithAnalyzersOptions
{
    /**
     * @var \Microsoft\CodeAnalysis\Diagnostics\AnalyzerOptions
     * Options passed to s.
     */
    public $Options;

    /**
     * @var bool
     * Flag indicating whether analysis can be performed concurrently on multiple threads.
     */
    public $ConcurrentAnalysis;

    /**
     * @var bool
     * Flag indicating whether analyzer execution time should be logged.
     */
    public $LogAnalyzerExecutionTime;

    /**
     * @var bool
     * Flag indicating whether analyzer diagnostics with  should be reported.
     */
    public $ReportSuppressedDiagnostics;

}
