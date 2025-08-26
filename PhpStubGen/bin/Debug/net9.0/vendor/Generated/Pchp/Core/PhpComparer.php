<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP regular comparison.
 */
class PhpComparer
{
    /**
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public function Compare($x, $y) {}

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
