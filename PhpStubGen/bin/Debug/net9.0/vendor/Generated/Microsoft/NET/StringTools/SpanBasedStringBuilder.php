<?php
declare(strict_types=1);

namespace Microsoft\NET\StringTools;

/**
 * Stub generated from .NET type Microsoft.NET.StringTools.SpanBasedStringBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A StringBuilder replacement that keeps a list of  spans making up the intermediate string rather than a copy of its characters. This has positive impact on both memory (no need to allocate space for the intermediate string) and time (no need to copy characters to the intermediate string).
 */
class SpanBasedStringBuilder implements \System\IDisposable
{
    /**
     * @var int
     * Gets the length of the string.
     */
    public $Length;

    /**
     * @var int
     * Gets the capacity of the SpanBasedStringBuilder in terms of number of spans it can hold without allocating.
     */
    public $Capacity;

    /**
     * @method void Append(string $value, int $startIndex, int $count)
     */
    /**
     * Creates a new enumerator for enumerating characters in this string. Does not allocate.
     * @return \Microsoft\NET\StringTools\SpanBasedStringBuilder\Enumerator The enumerator.
     */
    public function GetEnumerator() {}

    /**
     * Converts this instance to a System.String while first searching for a match in the intern table.
     * @return string
     */
    public function ToString() {}

    /**
     * Releases this instance.
     * @return void
     */
    public function Dispose() {}

    /**
     * Appends a string.
     * @param string $value The string to append.
     * @return void
     */
    public function Append($value) {}

    /**
     * Removes leading white-space characters from the string.
     * @return void
     */
    public function TrimStart() {}

    /**
     * Removes trailing white-space characters from the string.
     * @return void
     */
    public function TrimEnd() {}

    /**
     * Removes leading and trailing white-space characters from the string.
     * @return void
     */
    public function Trim() {}

    /**
     * Clears this instance making it represent an empty string.
     * @return void
     */
    public function Clear() {}

}
