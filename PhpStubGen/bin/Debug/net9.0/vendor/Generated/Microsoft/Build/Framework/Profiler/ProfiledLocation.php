<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\Profiler;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.Profiler.ProfiledLocation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Result of timing the evaluation of a given element at a given location
 */
class ProfiledLocation extends \System\ValueType
{
    /**
     * @var \System\TimeSpan
     */
    public $InclusiveTime;

    /**
     * @var \System\TimeSpan
     */
    public $ExclusiveTime;

    /**
     * @var int
     */
    public $NumberOfHits;

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
