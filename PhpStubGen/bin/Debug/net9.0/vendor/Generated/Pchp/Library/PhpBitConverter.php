<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpBitConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Binary data converter (implements pack/unpack PHP functions).
 */
abstract class PhpBitConverter
{
    /**
     * Formats given integers to a string of bytes according to specified format string.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $format The string defining the format of the result. See PHP manual for details.
     * @param array $args Integers to be formatted to binary data according to .
     * @return \Pchp\Core\PhpString Binary data.
     */
    public static function pack($ctx, $format, $args) {}

    /**
     * Unpacks data from a string of bytes into .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $format The string defining the items of the result. See PHP manual for details.
     * @param \Pchp\Core\PhpString $data The string of bytes to be unpacked.
     * @return \Pchp\Core\PhpArray The  containing unpacked data.
     */
    public static function unpack($ctx, $format, $data) {}

}
