<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.LinePosition
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Immutable representation of a line number and position within a SourceText instance.
 */
class LinePosition extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\LinePosition
     * A  that represents position 0 at line 0.
     */
    public static $Zero;

    /**
     * @var int
     * The line number. The first line in a file is defined as line 0 (zero based line numbering).
     */
    public $Line;

    /**
     * @var int
     * The character position within the line.
     */
    public $Character;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Determines whether two  are the same.
     * @param \Microsoft\CodeAnalysis\Text\LinePosition $other The object to compare.
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Provides a hash function for .
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Provides a string representation for .
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\LinePosition $other
     * @return int
     */
    public function CompareTo($other) {}

}
