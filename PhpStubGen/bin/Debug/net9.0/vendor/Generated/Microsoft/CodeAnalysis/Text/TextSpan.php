<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.TextSpan
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Immutable abstract representation of a span of text.  For example, in an error diagnostic that reports a location, it could come from a parsed string, text from a tool editor buffer, etc.
 */
class TextSpan extends \System\ValueType
{
    /**
     * @var int
     * Start point of the span.
     */
    public $Start;

    /**
     * @var int
     * End of the span.
     */
    public $End;

    /**
     * @var int
     * Length of the span.
     */
    public $Length;

    /**
     * @var bool
     * Determines whether or not the span is empty.
     */
    public $IsEmpty;

    /**
     * @method bool Contains(\Microsoft\CodeAnalysis\Text\TextSpan $span)
     * @method bool IntersectsWith(int $position)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Determines whether the position lies within the span.
     * @param int $position The position to check.
     * @return bool true if the position is greater than or equal to Start and strictly less than End, otherwise false.
     */
    public function Contains($position) {}

    /**
     * Determines whether  overlaps this span. Two spans are considered to overlap if they have positions in common and neither is empty. Empty spans do not overlap with any other span.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span The span to check.
     * @return bool true if the spans overlap, otherwise false.
     */
    public function OverlapsWith($span) {}

    /**
     * Determines whether  intersects this span. Two spans are considered to intersect if they have positions in common or the end of one span coincides with the start of the other span.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span The span to check.
     * @return bool true if the spans intersect, otherwise false.
     */
    public function IntersectsWith($span) {}

    /**
     * Creates a new  from  and  positions as opposed to a position and length.  The returned TextSpan contains the range with  inclusive, and  exclusive.
     * @param int $start
     * @param int $end
     * @return \Microsoft\CodeAnalysis\Text\TextSpan
     */
    public static function FromBounds($start, $end) {}

    /**
     * Determines if current instance of  is equal to another.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Produces a hash code for .
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Provides a string representation for .
     * @return string
     */
    public function ToString() {}

    /**
     * Compares current instance of  with another.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $other
     * @return int
     */
    public function CompareTo($other) {}

}
