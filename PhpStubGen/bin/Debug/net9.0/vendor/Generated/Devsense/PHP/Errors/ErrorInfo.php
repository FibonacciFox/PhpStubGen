<?php
declare(strict_types=1);

namespace Devsense\PHP\Errors;

/**
 * Stub generated from .NET type Devsense.PHP.Errors.ErrorInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An error descriptor.
 */
abstract class ErrorInfo
{
    /**
     * @var int
     * Unique error identifier.
     */
    public $Id;

    /**
     * @var string
     * Gets error message format string containing string formatter parameters ({0}, {1}, ...).
     */
    public $FormatString;

    /**
     * @var \Devsense\PHP\Errors\ErrorSeverity
     * Gets error severity.
     */
    public $Severity;

    /**
     * Formats the error message with given error arguments.
     * @param array $args Error message arguments.
     * @return string Error message. Cannot be null.
     */
    public function ToString($args) {}

}
