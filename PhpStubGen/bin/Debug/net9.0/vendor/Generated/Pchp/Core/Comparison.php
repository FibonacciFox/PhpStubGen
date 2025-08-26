<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Comparison
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP comparison semantic.
 */
abstract class Comparison
{
    /**
     * @method bool Ceq(int $lx, bool $by)
     * @method bool Ceq(int $lx, string $sy)
     * @method bool Ceq(float $dx, string $sy)
     * @method bool Ceq(string $sx, int $ly)
     * @method bool Ceq(string $sx, float $dy)
     * @method bool Ceq(string $sx, bool $by)
     * @method bool Ceq(string $sx, string $sy)
     * @method bool Ceq(string $sx, \Pchp\Core\PhpValue $y)
     * @method int Compare(float $dx, \Pchp\Core\PhpValue $y)
     * @method int Compare(bool $bx, \Pchp\Core\PhpValue $y)
     * @method int Compare(bool $bx, bool $by)
     * @method int Compare(string $sx, \Pchp\Core\PhpValue $y)
     * @method int Compare(\Pchp\Core\PhpString\Blob $sx, \Pchp\Core\PhpValue $y)
     * @method int Compare(\System\Object $x, \Pchp\Core\PhpValue $y)
     * @method int Compare(\Pchp\Core\PhpNumber $x, \Pchp\Core\PhpValue $y)
     * @method int Compare(\Pchp\Core\PhpArray $x, \Pchp\Core\PhpValue $y)
     * @method int Compare(\Pchp\Core\PhpValue $x, \Pchp\Core\PhpValue $y)
     * @method int Compare(\Pchp\Core\PhpValue $x, int $ly)
     * @method int Compare(int $x, int $y)
     * @method int Compare(float $x, float $y)
     * @method int Compare(string $sx, string $sy)
     * @method int Compare(\Pchp\Core\PhpString\Blob $sx, \Pchp\Core\PhpString\Blob $sy)
     * @method int Compare(string $sx, int $ly)
     * @method int Compare(string $sx, float $dy)
     * @method bool Equals(string $x, float $dy)
     */
    /**
     * @param int $lx
     * @param float $dy
     * @return bool
     */
    public static function Clt($lx, $dy) {}

    /**
     * @param int $lx
     * @param float $dy
     * @return bool
     */
    public static function Cgt($lx, $dy) {}

    /**
     * @param int $lx
     * @param float $dy
     * @return bool
     */
    public static function Ceq($lx, $dy) {}

    /**
     * @param \Pchp\Core\PhpValue $x
     * @return bool
     */
    public static function CeqNull($x) {}

    /**
     * @param int $lx
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public static function Compare($lx, $y) {}

    /**
     * @param \Pchp\Core\PhpValue $y
     * @return int
     */
    public static function CompareNull($y) {}

    /**
     * Compares two objects for equality in a manner of the PHP regular comparison.
     * @param string $x The first object.
     * @param int $ly The second object.
     * @return bool Whether the values of operands are the same.
     */
    public static function Equals($x, $ly) {}

}
