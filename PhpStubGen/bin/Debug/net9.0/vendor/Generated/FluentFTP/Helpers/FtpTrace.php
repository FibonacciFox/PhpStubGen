<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.FtpTrace
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used for transaction logging and debug information.
 */
abstract class FtpTrace
{
    /**
     * @var bool
     * Should FTP communication be logged to console?
     */
    public static $LogToConsole;

    /**
     * @var string
     * Set this to a file path to append all FTP communication to it.
     */
    public static $LogToFile;

    /**
     * @var bool
     * Should the function calls be logged in Verbose mode?
     */
    public static $LogFunctions;

    /**
     * @var bool
     * Should the FTP server IP addresses be included in the logs?
     */
    public static $LogIP;

    /**
     * @var bool
     * Should the FTP usernames be included in the logs?
     */
    public static $LogUserName;

    /**
     * @var bool
     * Should the FTP passwords be included in the logs?
     */
    public static $LogPassword;

    /**
     * @var bool
     * Should we trace at all?
     */
    public static $EnableTracing;

    /**
     * @method void Write(\FluentFTP\FtpTraceLevel $eventType, string $message)
     * @method void WriteLine(\FluentFTP\FtpTraceLevel $eventType, \System\Object $message)
     */
    /**
     * Write to the TraceListeners
     * @param string $message The message to write
     * @return void
     */
    public static function Write($message) {}

    /**
     * Write to the TraceListeners
     * @param \System\Object $message The message to write
     * @return void
     */
    public static function WriteLine($message) {}

    /**
     * Write to the TraceListeners, for the purpose of logging a API function call
     * @param string $function The name of the API function
     * @param array $args The args passed to the function
     * @return void
     */
    public static function WriteFunc($function, $args = null) {}

}
