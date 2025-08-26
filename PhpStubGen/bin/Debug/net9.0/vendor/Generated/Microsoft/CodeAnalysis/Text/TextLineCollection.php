<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.TextLineCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract base class for  collections.
 */
abstract class TextLineCollection
{
    /**
     * @var int
     * The count of  items in the collection
     */
    public $Count;

    /**
     * The index of the TextLine that encompasses the character position.
     * @param int $position
     * @return int
     */
    public function IndexOf($position) {}

    /**
     * Gets a  that encompasses the character position.
     * @param int $position
     * @return \Microsoft\CodeAnalysis\Text\TextLine
     */
    public function GetLineFromPosition($position) {}

    /**
     * Gets a  corresponding to a character position.
     * @param int $position
     * @return \Microsoft\CodeAnalysis\Text\LinePosition
     */
    public function GetLinePosition($position) {}

    /**
     * Convert a  to a .
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @return \Microsoft\CodeAnalysis\Text\LinePositionSpan
     */
    public function GetLinePositionSpan($span) {}

    /**
     * Convert a  to a position.
     * @param \Microsoft\CodeAnalysis\Text\LinePosition $position
     * @return int
     */
    public function GetPosition($position) {}

    /**
     * Convert a  to .
     * @param \Microsoft\CodeAnalysis\Text\LinePositionSpan $span
     * @return \Microsoft\CodeAnalysis\Text\TextSpan
     */
    public function GetTextSpan($span) {}

    /**
     * @return \Microsoft\CodeAnalysis\Text\TextLineCollection\Enumerator
     */
    public function GetEnumerator() {}

}
