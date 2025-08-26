<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AnalyzerConfig
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single EditorConfig file, see http://editorconfig.org for details about the format.
 */
class AnalyzerConfig
{
    /**
     * @method \Microsoft\CodeAnalysis\AnalyzerConfig Parse(\Microsoft\CodeAnalysis\Text\SourceText $text, string $pathToFile)
     */
    /**
     * Parses an editor config file text located at the given path. No parsing errors are reported. If any line contains a parse error, it is dropped.
     * @param string $text
     * @param string $pathToFile
     * @return \Microsoft\CodeAnalysis\AnalyzerConfig
     */
    public static function Parse($text, $pathToFile) {}

}
