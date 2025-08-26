<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.CompilationWithAnalyzers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CompilationWithAnalyzers
{
    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     * Underlying  with a non-null , used to drive analyzer execution.
     */
    public $Compilation;

    /**
     * @var \Microsoft\CodeAnalysis\Diagnostics\CompilationWithAnalyzersOptions
     * Options to configure analyzer execution.
     */
    public $AnalysisOptions;

    /**
     * @var \System\Threading\CancellationToken
     * An optional cancellation token which can be used to cancel analysis. Note: This token is only used if the API invoked to get diagnostics doesn't provide a cancellation token.
     */
    public $CancellationToken;

}
