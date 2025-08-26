<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Convert
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Convert
{
    /**
     * Converts a character to a digit.
     * @param \System\Char $c The character [0-9A-Za-z].
     * @return int The digit represented by the character or on non-alpha-numeric characters.
     */
    public static function AlphaNumericToDigit($c) {}

    /**
     * Converts a character to a digit.
     * @param \System\Char $c The character [0-9].
     * @return int The digit represented by the character or on non-numeric characters.
     */
    public static function NumericToDigit($c) {}

}
