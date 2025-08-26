<?php
declare(strict_types=1);

namespace Avalonia\Logging;

/**
 * Stub generated from .NET type Avalonia.Logging.ILogSink
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a sink for Avalonia logging messages.
 */
interface ILogSink
{
    /**
     * Checks if given log level and area is enabled.
     * @param \Avalonia\Logging\LogEventLevel $level The log event level.
     * @param string $area The log area.
     * @return bool if given log level is enabled.
     */
    public function IsEnabled($level, $area);

    /**
     * Logs an event.
     * @param \Avalonia\Logging\LogEventLevel $level The log event level.
     * @param string $area The area that the event originates.
     * @param \System\Object $source The object from which the event originates.
     * @param string $messageTemplate The message template.
     * @return void
     */
    public function Log($level, $area, $source, $messageTemplate);

    /**
     * @method void Log(\Avalonia\Logging\LogEventLevel $level, string $area, \System\Object $source, string $messageTemplate, array $propertyValues)
     */
}
