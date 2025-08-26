<?php
declare(strict_types=1);

namespace MySqlConnector\Logging;

/**
 * Stub generated from .NET type MySqlConnector.Logging.NoOpLogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * is an implementation of  that does nothing.
 */
class NoOpLogger implements \MySqlConnector\Logging\IMySqlConnectorLogger
{
    /**
     * @var \MySqlConnector\Logging\IMySqlConnectorLogger
     * Returns a singleton instance of .
     */
    public static $Instance;

    /**
     * Returns false.
     * @param \MySqlConnector\Logging\MySqlConnectorLogLevel $level
     * @return bool
     */
    public function IsEnabled($level) {}

    /**
     * Ignores the specified log message.
     * @param \MySqlConnector\Logging\MySqlConnectorLogLevel $level
     * @param string $message
     * @param array $args
     * @param \System\Exception $exception
     * @return void
     */
    public function Log($level, $message, $args = null, $exception = null) {}

}
