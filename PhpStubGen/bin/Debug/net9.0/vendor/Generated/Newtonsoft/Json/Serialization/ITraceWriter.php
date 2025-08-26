<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.ITraceWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a trace writer.
 */
interface ITraceWriter
{
    /**
     * @property \System\Diagnostics\TraceLevel $LevelFilter Gets the  that will be used to filter the trace messages passed to the writer. For example a filter level of  will exclude  messages and include , and  messages.
     */
    /**
     * Writes the specified trace level, message and optional exception.
     * @param \System\Diagnostics\TraceLevel $level The  at which to write this trace.
     * @param string $message The trace message.
     * @param \System\Exception $ex The trace exception. This parameter is optional.
     * @return void
     */
    public function Trace($level, $message, $ex);

}
