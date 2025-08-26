<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Serialization;

/**
 * Stub generated from .NET type Newtonsoft.Json.Serialization.MemoryTraceWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a trace writer that writes to memory. When the trace message limit is reached then old trace messages will be removed as new messages are added.
 */
class MemoryTraceWriter implements \Newtonsoft\Json\Serialization\ITraceWriter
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
     * Returns a  of the most recent trace messages.
     * @return string A  of the most recent trace messages.
     */
    public function ToString() {}

    /**
     * @return \System\Diagnostics\TraceLevel
     */
    public function get_LevelFilter() {}

}
