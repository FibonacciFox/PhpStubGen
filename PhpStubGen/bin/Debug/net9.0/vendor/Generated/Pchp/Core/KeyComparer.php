<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.KeyComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Compares keys of dictionary entries by specified comparer.
 */
class KeyComparer
{
    /**
     * String comparer.
     * @param \Pchp\Core\Context $ctx
     * @param bool $caseInsensitive
     * @return \Pchp\Core\KeyComparer
     */
    public static function String($ctx, $caseInsensitive) {}

    /**
     * String comparer with reverse order.
     * @param \Pchp\Core\Context $ctx
     * @param bool $caseInsensitive
     * @return \Pchp\Core\KeyComparer
     */
    public static function ReverseString($ctx, $caseInsensitive) {}

    /**
     * @param \Pchp\Core\IntStringKey $x
     * @param \Pchp\Core\IntStringKey $y
     * @return int
     */
    public function Compare($x, $y) {}

}
