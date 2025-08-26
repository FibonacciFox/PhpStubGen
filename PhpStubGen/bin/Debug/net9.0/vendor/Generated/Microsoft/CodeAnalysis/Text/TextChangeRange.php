<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.TextChangeRange
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the change to a span of text.
 */
class TextChangeRange extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The span of text before the edit which is being changed
     */
    public $Span;

    /**
     * @var int
     * Width of the span after the edit.  A 0 here would represent a delete
     */
    public $NewLength;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Compares current instance of  to another.
     * @param \Microsoft\CodeAnalysis\Text\TextChangeRange $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Provides hash code for current instance of .
     * @return int
     */
    public function GetHashCode() {}

}
