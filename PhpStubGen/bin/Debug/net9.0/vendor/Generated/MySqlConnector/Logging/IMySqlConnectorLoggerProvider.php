<?php
declare(strict_types=1);

namespace MySqlConnector\Logging;

/**
 * Stub generated from .NET type MySqlConnector.Logging.IMySqlConnectorLoggerProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implementations of  create logger instances.
 */
interface IMySqlConnectorLoggerProvider
{
    /**
     * Creates a logger with the specified name. This method may be called from multiple threads and must be thread-safe.
     * @param string $name
     * @return \MySqlConnector\Logging\IMySqlConnectorLogger
     */
    public function CreateLogger($name);

}
