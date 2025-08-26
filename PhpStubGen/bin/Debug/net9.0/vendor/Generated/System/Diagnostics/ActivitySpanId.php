<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.ActivitySpanId
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ActivitySpanId extends \System\ValueType
{
    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @return \System\Diagnostics\ActivitySpanId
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
     * @param \System\Diagnostics\ActivitySpanId $spanId
     * @return bool
     */
    public function Equals($spanId) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
