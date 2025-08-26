<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.ValueComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Compares values of dictionary entries by specified comparer.
 */
class ValueComparer
{
    /**
     * String comparer.
     * @param \Pchp\Core\Context $ctx
     * @param bool $caseInsensitive
     * @return \Pchp\Core\ValueComparer
     */
    public static function String($ctx, $caseInsensitive = null) {}

    /**
     * String comparer with reverse order.
     * @param \Pchp\Core\Context $ctx
     * @param bool $caseInsensitive
     * @return \Pchp\Core\ValueComparer
     */
    public static function ReverseString($ctx, $caseInsensitive = null) {}

    /**
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public function Compare($x, $y) {}

}
