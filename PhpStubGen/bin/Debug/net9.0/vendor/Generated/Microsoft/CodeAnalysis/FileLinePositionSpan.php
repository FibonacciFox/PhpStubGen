<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FileLinePositionSpan
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a span of text in a source code file in terms of file name, line number, and offset within line. However, the file is actually whatever was passed in when asked to parse; there may not really be a file.
 */
class FileLinePositionSpan extends \System\ValueType
{
    /**
     * @var string
     * Path, or null if the span represents an invalid value.
     */
    public $Path;

    /**
     * @var bool
     * True if the  is a mapped path.
     */
    public $HasMappedPath;

    /**
     * @var \Microsoft\CodeAnalysis\Text\LinePosition
     * Gets the  of the start of the span.
     */
    public $StartLinePosition;

    /**
     * @var \Microsoft\CodeAnalysis\Text\LinePosition
     * Gets the  of the end of the span.
     */
    public $EndLinePosition;

    /**
     * @var \Microsoft\CodeAnalysis\Text\LinePositionSpan
     * Gets the span.
     */
    public $Span;

    /**
     * @var bool
     * Returns true if the span represents a valid location.
     */
    public $IsValid;

    /**
     * @method bool Equals(\System\Object $other)
     */
    /**
     * Determines if two FileLinePositionSpan objects are equal.
     * @param \Microsoft\CodeAnalysis\FileLinePositionSpan $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Serves as a hash function for FileLinePositionSpan.
     * @return int The hash code.
     */
    public function GetHashCode() {}

    /**
     * Returns a  that represents FileLinePositionSpan.
     * @return string The string representation of FileLinePositionSpan.
     */
    public function ToString() {}

}
