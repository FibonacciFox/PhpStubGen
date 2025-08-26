<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AnalyzerConfigSet
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of , and can compute the effective analyzer options for a given source file. This is used to collect all the  files for that would apply to a compilation.
 */
class AnalyzerConfigSet
{
    /**
     * Returns a  for a source file. This computes which  rules applies to this file, and correctly applies precedence rules if there are multiple rules for the same file.
     * @param string $sourcePath The path to a file such as a source file or additional file. Must be non-null.
     * @return \Microsoft\CodeAnalysis\AnalyzerConfigOptionsResult
     */
    public function GetOptionsForSourcePath($sourcePath) {}

}
