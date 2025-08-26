<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.CompilationStartAnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for a compilation start action. A compilation start action can use a  to register actions to be executed at any of: compilation end,completion of parsing a code document,completion of semantic analysis of a code document,completion of semantic analysis of a symbol,start of semantic analysis of a method body or an expression appearing outside a method body,completion of semantic analysis of a method body or an expression appearing outside a method body, orcompletion of semantic analysis of a syntax node.
 */
abstract class CompilationStartAnalysisContext
{
    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     * that is the subject of the analysis.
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

}
