<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ErrorLogOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options controlling the generation of a SARIF log file containing compilation or analyzer diagnostics.
 */
class ErrorLogOptions
{
    /**
     * @var string
     * Absolute path of the error log file.
     */
    public $Path;

    /**
     * @var \Microsoft\CodeAnalysis\SarifVersion
     * Version of the SARIF format used in the error log.
     */
    public $SarifVersion;

}
