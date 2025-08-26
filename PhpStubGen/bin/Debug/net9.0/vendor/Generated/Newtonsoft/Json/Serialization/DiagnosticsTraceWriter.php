<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.DiagnosticsTraceWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a trace writer that writes to the application's  instances.
 */
class DiagnosticsTraceWriter implements \Newtonsoft\Json\Serialization\ITraceWriter
{
    /**
     * @var \System\Diagnostics\TraceLevel
     * Gets the  that will be used to filter the trace messages passed to the writer. For example a filter level of  will exclude  messages and include , and  messages.
     */
    public $LevelFilter;

    /**
     * Writes the specified trace level, message and optional exception.
     * @param \System\Diagnostics\TraceLevel $level The  at which to write this trace.
     * @param string $message The trace message.
     * @param \System\Exception $ex The trace exception. This parameter is optional.
     * @return void
     */
    public function Trace($level, $message, $ex) {}

    /**
     * @return \System\Diagnostics\TraceLevel
     */
    public function get_LevelFilter() {}

}
