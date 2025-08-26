<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.StrictComparison
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP strict comparison semantic.
 */
abstract class StrictComparison
{
    /**
     * @method bool Ceq(int $lx, \Pchp\Core\PhpValue $y)
     * @method bool Ceq(int $lx, \Pchp\Core\PhpNumber $y)
     * @method bool Ceq(float $dx, \Pchp\Core\PhpValue $y)
     * @method bool Ceq(float $dx, \Pchp\Core\PhpNumber $y)
     * @method bool Ceq(string $sx, \Pchp\Core\PhpValue $y)
     * @method bool Ceq(\Pchp\Core\PhpValue $x, bool $by)
     * @method bool Ceq(\Pchp\Core\PhpValue $x, string $sy)
     * @method bool Ceq(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpValue $y)
     */
    /**
     * @param bool $bx
     * @param \Pchp\Core\PhpValue $y
     * @return bool
     */
    public static function Ceq($bx, $y) {}

    /**
     * @param \Pchp\Core\PhpValue $x
     * @return bool
     */
    public static function CeqNull($x) {}

}
