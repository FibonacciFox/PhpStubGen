<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpLocaleStringComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements PHP locale string comparison.
 */
class PhpLocaleStringComparer
{
    /**
     * @var \System\Globalization\CultureInfo
     * A culture used for comparison.
     */
    public $Culture;

    /**
     * @var \System\Globalization\CompareOptions
     * Whether the comparer is ignoring case.
     */
    public $CompareOptions;

    /**
     * Compares two objects in a manner of PHP string comparison.
     * @param \Pchp\Core\PhpValue $x
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public function Compare($x, $y) {}

}
