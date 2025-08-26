<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.ActivityContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ActivityContext extends \System\ValueType
{
    /**
     * @var \System\Diagnostics\ActivityTraceId
     */
    public $TraceId;

    /**
     * @var \System\Diagnostics\ActivitySpanId
     */
    public $SpanId;

    /**
     * @var \System\Diagnostics\ActivityTraceFlags
     */
    public $TraceFlags;

    /**
     * @var string
     */
    public $TraceState;

    /**
     * @var bool
     */
    public $IsRemote;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param string $traceParent
     * @param string $traceState
     * @return \System\Diagnostics\ActivityContext
     */
    public static function Parse($traceParent, $traceState) {}

    /**
     * @param \System\Diagnostics\ActivityContext $value
     * @return bool
     */
    public function Equals($value) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
