<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.DiagnosticFormatter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Formats  messages.
 */
class DiagnosticFormatter
{
    /**
     * Formats the  message using the optional .
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic The diagnostic.
     * @param \System\IFormatProvider $formatter The formatter; or null to use the default formatter.
     * @return string The formatted message.
     */
    public function Format($diagnostic, $formatter = null) {}

}
