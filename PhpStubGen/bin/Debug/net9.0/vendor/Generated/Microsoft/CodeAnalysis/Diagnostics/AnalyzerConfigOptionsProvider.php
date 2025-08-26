<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.AnalyzerConfigOptionsProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provide options from an analyzer config file keyed on a source file.
 */
abstract class AnalyzerConfigOptionsProvider
{
    /**
     * @var \Microsoft\CodeAnalysis\Diagnostics\AnalyzerConfigOptions
     * Gets global options that do not apply to any specific file
     */
    public $GlobalOptions;

    /**
     * @method \Microsoft\CodeAnalysis\Diagnostics\AnalyzerConfigOptions GetOptions(\Microsoft\CodeAnalysis\AdditionalText $textFile)
     */
    /**
     * Get options for a given .
     * @param \Microsoft\CodeAnalysis\SyntaxTree $tree
     * @return \Microsoft\CodeAnalysis\Diagnostics\AnalyzerConfigOptions
     */
    public function GetOptions($tree) {}

}
