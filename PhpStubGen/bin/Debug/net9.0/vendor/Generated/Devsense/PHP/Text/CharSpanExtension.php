<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.CharSpanExtension
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods to .
 */
abstract class CharSpanExtension
{
    /**
     * @method \Devsense\PHP\Text\CharSpan Substring(\Devsense\PHP\Text\CharSpan $chars, int $index, int $length)
     * @method bool EndsWith(\Devsense\PHP\Text\CharSpan $chars, \Devsense\PHP\Text\CharSpan $text)
     * @method bool StartsWith(\Devsense\PHP\Text\CharSpan $chars, \Devsense\PHP\Text\CharSpan $text)
     */
    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @return \Devsense\PHP\Text\CharSpan
     */
    public static function TrimLeft($chars) {}

    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @return \Devsense\PHP\Text\CharSpan
     */
    public static function TrimRight($chars) {}

    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @return \Devsense\PHP\Text\CharSpan
     */
    public static function Trim($chars) {}

    /**
     * Finds last whitespace character and returns substring that follows.
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @return \Devsense\PHP\Text\CharSpan
     */
    public static function LastWord($chars) {}

    /**
     * Gets last character of the span or '\0' if span is empty.
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @return \System\Char
     */
    public static function LastChar($chars) {}

    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @param int $index
     * @return \Devsense\PHP\Text\CharSpan
     */
    public static function Substring($chars, $index) {}

    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @param string $text
     * @return bool
     */
    public static function EndsWith($chars, $text) {}

    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @param string $text
     * @return bool
     */
    public static function StartsWith($chars, $text) {}

    /**
     * @param \Devsense\PHP\Text\CharSpan $chars
     * @param \System\Char $ch
     * @return int
     */
    public static function LastIndexOf($chars, $ch) {}

}
