<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpNaturalComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP natural comparison.
 */
class PhpNaturalComparer
{
    /**
     * @method int CompareStrings(string $x, string $y, bool $caseInsensitive)
     */
    /**
     * Compares two objects using the natural ordering.
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public function Compare($x, $y) {}

    /**
     * @param string $x
     * @param string $y
     * @return int
     */
    public function CompareStrings($x, $y) {}

    /**
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return bool
     */
    public function Equals($x, $y) {}

    /**
     * @param \Pchp\Core\PhpValue $obj
     * @return int
     */
    public function GetHashCode($obj) {}

}
