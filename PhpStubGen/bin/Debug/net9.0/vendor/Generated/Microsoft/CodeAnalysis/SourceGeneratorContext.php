<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SourceGeneratorContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Context passed to a source generator when  is called
 */
class SourceGeneratorContext extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Compilation
     * Get the current  at the time of execution.
     */
    public $Compilation;

    /**
     * @var \Microsoft\CodeAnalysis\Diagnostics\AnalyzerConfigOptionsProvider
     * Allows access to options provided by an analyzer config
     */
    public $AnalyzerConfigOptions;

    /**
     * @var \Microsoft\CodeAnalysis\ISyntaxReceiver
     * If the generator registered an  during initialization, this will be the instance created for this generation pass.
     */
    public $SyntaxReceiver;

    /**
     * @var \System\Threading\CancellationToken
     * A  that can be checked to see if the generation should be cancelled.
     */
    public $CancellationToken;

    /**
     * Adds a  to the compilation
     * @param string $hintName An identifier that can be used to reference this source text, must be unique within this generator
     * @param \Microsoft\CodeAnalysis\Text\SourceText $sourceText The  to add to the compilation
     * @return void
     */
    public function AddSource($hintName, $sourceText) {}

    /**
     * Adds a  to the users compilation
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic The diagnostic that should be added to the compilation
     * @return void
     */
    public function ReportDiagnostic($diagnostic) {}

}
