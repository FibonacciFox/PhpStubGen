<?php
declare(strict_types=1);

namespace Mono\Posix;

/**
 * Stub generated from .NET type Mono.Posix.Catalog
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Catalog
{
    /**
     * @param string $package
     * @param string $localedir
     * @return void
     */
    public static function Init($package, $localedir) {}

    /**
     * @param string $s
     * @return string
     */
    public static function GetString($s) {}

    /**
     * @param string $s
     * @param string $p
     * @param int $n
     * @return string
     */
    public static function GetPluralString($s, $p, $n) {}

}
