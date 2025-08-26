<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.LoggingExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class LoggingExtensions
{
    /**
     * Logs Avalonia events to the  sink.
     * @param \Avalonia\AppBuilder $builder The app builder instance.
     * @param \Avalonia\Logging\LogEventLevel $level The minimum level to log.
     * @param array $areas The areas to log. Valid values are listed in .
     * @return \Avalonia\AppBuilder The app builder instance.
     */
    public static function LogToTrace($builder, $level = null, $areas) {}

    /**
     * Logs Avalonia events to a TextWriter
     * @param \Avalonia\AppBuilder $builder The app builder instance.
     * @param \System\IO\TextWriter $writer The TextWriter that's used for log events.
     * @param \Avalonia\Logging\LogEventLevel $level The minimum level to log.
     * @param array $areas The areas to log. Valid values are listed in .
     * @return \Avalonia\AppBuilder The app builder instance.
     */
    public static function LogToTextWriter($builder, $writer, $level = null, $areas) {}

}
