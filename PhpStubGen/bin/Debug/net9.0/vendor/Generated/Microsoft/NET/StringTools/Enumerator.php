<?php
declare(strict_types=1);

namespace Microsoft\NET\StringTools;

/**
 * Stub generated from .NET type Microsoft.NET.StringTools.SpanBasedStringBuilder.Enumerator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enumerator for the top-level class. Enumerates characters of the string.
 */
class Enumerator extends \System\ValueType
{
    /**
     * @var \System\Char
     * Returns the current character.
     */
    public $Current;

    /**
     * Moves to the next character.
     * @return bool True if there is another character, false if the enumerator reached the end.
     */
    public function MoveNext() {}

}
