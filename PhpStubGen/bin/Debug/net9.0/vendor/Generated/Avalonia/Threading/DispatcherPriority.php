<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.DispatcherPriority
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the priorities with which jobs can be invoked on a .
 */
class DispatcherPriority extends \System\ValueType
{
    /**
     * @var int
     * The integer value of the priority
     */
    public $Value;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param int $value
     * @return \Avalonia\Threading\DispatcherPriority
     */
    public static function FromValue($value) {}

    /**
     * @param \Avalonia\Threading\DispatcherPriority $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \Avalonia\Threading\DispatcherPriority $other
     * @return int
     */
    public function CompareTo($other) {}

    /**
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @param string $parameterName
     * @return void
     */
    public static function Validate($priority, $parameterName) {}

    /**
     * @return string
     */
    public function ToString() {}

}
