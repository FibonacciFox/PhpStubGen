<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ReportDiagnostic
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes how to report a warning diagnostic.
 */
class ReportDiagnostic
{
    public const int Default = 0;
    public const int Error = 1;
    public const int Warn = 2;
    public const int Info = 3;
    public const int Hidden = 4;
    public const int Suppress = 5;
}
