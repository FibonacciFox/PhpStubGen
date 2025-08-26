<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Diagnostics;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Diagnostics.AnalyzerLoadFailureEventArgs.FailureErrorCode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FailureErrorCode
{
    public const int None = 0;
    public const int UnableToLoadAnalyzer = 1;
    public const int UnableToCreateAnalyzer = 2;
    public const int NoAnalyzers = 3;
}
