<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.TextUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class TextUtils
{
    /**
     * Gets length of line break character sequence if any.
     * @param string $text Document text.
     * @param int $position Index of character within  to look at.
     * @return int Length of line break character sequence at . In case of no line break, 0 is returned.
     */
    public static function LengthOfLineBreak($text, $position) {}

    /**
     * Gets  of whole .
     * @param \Devsense\PHP\Text\ILineBreaks $lineBreaks Information about line breaks in the document. Cannot be null.
     * @param int $line Line number.
     * @return \Devsense\PHP\Text\Span of line specified by parameter  within the document .
     */
    public static function GetLineSpan($lineBreaks, $line) {}

    /**
     * Gets line number from  within document.
     * @param \Devsense\PHP\Text\ILineBreaks $lines Reference to line breaks object.
     * @param int $position Position within document.
     * @return int Line number.
     */
    public static function GetLineFromPosition($lines, $position) {}

    /**
     * Gets number as string. Numbers in range (0,9) don't cause a new string allocation.
     * @param int $number
     * @return string
     */
    public static function GetNumeral($number) {}

    /**
     * @param string $str
     * @param \Devsense\PHP\Text\Span $span
     * @return string
     */
    public static function Substring($str, $span) {}

}
