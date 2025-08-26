<?php
declare(strict_types=1);

namespace Pchp\Library\Standard;

/**
 * Stub generated from .NET type Pchp.Library.Standard.Errors
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Errors
{
    /**
     * Send an error message to the defined error handling routines.
     * @param string $message
     * @param \Pchp\Library\Standard\Errors\ErrorLogType $message_type
     * @param string $destination
     * @param string $extra_headers
     * @return bool
     */
    public static function error_log($message, $message_type = null, $destination = null, $extra_headers = null) {}

    /**
     * Gets information about the last error that occurred.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @return \Pchp\Core\PhpArray Array with error information or null if there is no error.
     */
    public static function error_get_last($ctx) {}

    /**
     * Clear the most recent error.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function error_clear_last($ctx) {}

}
