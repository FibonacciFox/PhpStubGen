<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.AnalysisContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context for initializing an analyzer. Analyzer initialization can use an  to register actions to be executed at any of: compilation start,compilation end,completion of parsing a code document,completion of semantic analysis of a code document,completion of semantic analysis of a symbol,start of semantic analysis of a method body or an expression appearing outside a method body,completion of semantic analysis of a method body or an expression appearing outside a method body, orcompletion of semantic analysis of a syntax node.
 */
abstract class AnalysisContext
{
    /**
     * Enable concurrent execution of analyzer actions registered by this analyzer. An analyzer that registers for concurrent execution can have better performance than a non-concurrent analyzer. However, such an analyzer must ensure that its actions can execute correctly in parallel.
     * @return void
     */
    public function EnableConcurrentExecution() {}

    /**
     * Configure analysis mode of generated code for this analyzer. Non-configured analyzers will default to an appropriate default mode for generated code. It is recommended for the analyzer to invoke this API with the required  setting.
     * @param \Microsoft\CodeAnalysis\Diagnostics\GeneratedCodeAnalysisFlags $analysisMode
     * @return void
     */
    public function ConfigureGeneratedCodeAnalysis($analysisMode) {}

}
