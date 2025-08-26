<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.ActivityTraceId
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ActivityTraceId extends \System\ValueType
{
    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @return \System\Diagnostics\ActivityTraceId
     */
    public static function CreateRandom() {}

    /**
     * @return string
     */
    public function ToHexString() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Diagnostics\ActivityTraceId $traceId
     * @return bool
     */
    public function Equals($traceId) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
