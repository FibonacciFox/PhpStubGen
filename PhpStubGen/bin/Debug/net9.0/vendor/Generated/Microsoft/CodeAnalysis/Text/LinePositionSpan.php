<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.LinePositionSpan
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Immutable span represented by a pair of line number and index within the line.
 */
class LinePositionSpan extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\LinePosition
     * Gets the start position of the span.
     */
    public $Start;

    /**
     * @var \Microsoft\CodeAnalysis\Text\LinePosition
     * Gets the end position of the span.
     */
    public $End;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\Text\LinePositionSpan $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Provides a string representation for .
     * @return string
     */
    public function ToString() {}

}
