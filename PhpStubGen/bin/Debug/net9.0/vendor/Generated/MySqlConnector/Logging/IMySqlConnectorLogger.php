<?php
declare(strict_types=1);

namespace MySqlConnector\Logging;

/**
 * Stub generated from .NET type MySqlConnector.Logging.IMySqlConnectorLogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implementations of  write logs to a particular target.
 */
interface IMySqlConnectorLogger
{
    /**
     * Returns true if logging for this logger is enabled at the specified level.
     * @param \MySqlConnector\Logging\MySqlConnectorLogLevel $level The log level.
     * @return bool true if logging is enabled; otherwise, false.
     */
    public function IsEnabled($level);

    /**
     * Writes a log message to the target.
     * @param \MySqlConnector\Logging\MySqlConnectorLogLevel $level The log level.
     * @param string $message The log message. See documentation for  for notes on interpreting {0} within this string.
     * @param array $args If not null or empty, then  includes formatting placeholders (e.g., {0}) which must be replaced with the arguments in , using  or similar. If null or an empty array, then  is a literal string; any curly braces within it must be treated as literal characters, not formatting placeholders.
     * @param \System\Exception $exception If not null, an  associated with the log message.
     * @return void
     */
    public function Log($level, $message, $args = null, $exception = null);

}
