<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Memory;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Memory.RowInterval
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an interval of rows in a  and/or
 */
class RowInterval extends \System\ValueType
{
    /**
     * @var int
     * Gets the inclusive minimum row.
     */
    public $Min;

    /**
     * @var int
     * Gets the exclusive maximum row.
     */
    public $Max;

    /**
     * @var int
     * Gets the difference ( - ).
     */
    public $Height;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \SixLabors\ImageSharp\Memory\RowInterval $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
