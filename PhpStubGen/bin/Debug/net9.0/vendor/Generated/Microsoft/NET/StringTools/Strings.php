<?php
declare(strict_types=1);

namespace Microsoft\NET\StringTools;

/**
 * Stub generated from .NET type Microsoft.NET.StringTools.Strings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Strings
{
    /**
     * Interns the given string, keeping only a weak reference to the returned value.
     * @param string $str The string to intern.
     * @return string A string equal to , could be the same object as .
     */
    public static function WeakIntern($str) {}

    /**
     * Returns a new or recycled .
     * @return \Microsoft\NET\StringTools\SpanBasedStringBuilder The SpanBasedStringBuilder.
     */
    public static function GetSpanBasedStringBuilder() {}

    /**
     * Enables diagnostics in the interner. Call  to retrieve the diagnostic data.
     * @return void
     */
    public static function EnableDiagnostics() {}

    /**
     * Retrieves the diagnostic data describing the current state of the interner. Make sure to call  beforehand.
     * @return string
     */
    public static function CreateDiagnosticReport() {}

}
