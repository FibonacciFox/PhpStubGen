<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Errors
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Errors
{
    /**
     * @method int error_reporting(\Pchp\Core\Context $ctx, \Pchp\Core\PhpError $new_error_level)
     */
    /**
     * Retrieves the current error reporting level.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @return int The bitmask of error types which are reported. Returns 0 if error reporting is disabled by means of @ operator.
     */
    public static function error_reporting($ctx) {}

    /**
     * Sets user defined handler to handle errors.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\IPhpCallable $error_handler The user callback called to handle an error.
     * @param \Pchp\Core\PhpErrorSets $error_types Error types to be handled by the handler.
     * @return \Pchp\Core\PhpValue The PHP representation of previous user handler, null if there is no user one, or false if  is invalid or empty.
     */
    public static function set_error_handler($ctx, $error_handler, $error_types = null) {}

    /**
     * Restores the previous user error handler if there was any.
     * @param \Pchp\Core\Context $ctx
     * @return bool
     */
    public static function restore_error_handler($ctx) {}

    /**
     * Sets user defined handler to handle exceptions.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Pchp\Core\IPhpCallable $exception_handler The user callback called to handle an exceptions.
     * @return \Pchp\Core\PhpValue The PHP representation of previous user handler, null if there is no user one, or false if  is invalid or empty.
     */
    public static function set_exception_handler($ctx, $exception_handler) {}

    /**
     * Restores the previous user error handler if there was any.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @return bool This function always returns TRUE.
     */
    public static function restore_exception_handler($ctx) {}

    /**
     * Generates a user-level error/warning/notice message.
     * @param \Pchp\Core\Context $ctx
     * @param string $message
     * @param \Pchp\Core\PhpError $error_type
     * @return bool
     */
    public static function trigger_error($ctx, $message, $error_type = null) {}

    /**
     * Alias of .
     * @param \Pchp\Core\Context $ctx
     * @param string $message
     * @param \Pchp\Core\PhpError $error_type
     * @return bool
     */
    public static function user_error($ctx, $message, $error_type = null) {}

    /**
     * Generates a backtrace.
     * @param int $options
     * @param int $limit
     * @return \Pchp\Core\PhpArray
     */
    public static function debug_backtrace($options = null, $limit = null) {}

    /**
     * Prints a backtrace.
     * @param \Pchp\Core\Context $ctx
     * @param int $options
     * @param int $limit
     * @return void
     */
    public static function debug_print_backtrace($ctx, $options = null, $limit = null) {}

}
