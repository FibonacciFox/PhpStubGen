<?php
declare(strict_types=1);

namespace Avalonia\Logging;

/**
 * Stub generated from .NET type Avalonia.Logging.Logger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Logs avalonia messages.
 */
abstract class Logger
{
    /**
     * @var \Avalonia\Logging\ILogSink
     * Gets or sets the application-defined sink that receives the messages.
     */
    public static $Sink;

    /**
     * Checks if given log level is enabled.
     * @param \Avalonia\Logging\LogEventLevel $level The log event level.
     * @param string $area The log area.
     * @return bool if given log level is enabled.
     */
    public static function IsEnabled($level, $area) {}

}
