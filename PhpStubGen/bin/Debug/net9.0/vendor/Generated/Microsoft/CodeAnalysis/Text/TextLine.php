<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Text;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Text.TextLine
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information about the character boundaries of a single line of text.
 */
class TextLine extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\Text\SourceText
     * Gets the source text.
     */
    public $Text;

    /**
     * @var int
     * Gets the zero-based line number.
     */
    public $LineNumber;

    /**
     * @var int
     * Gets the start position of the line.
     */
    public $Start;

    /**
     * @var int
     * Gets the end position of the line not including the line break.
     */
    public $End;

    /**
     * @var int
     * Gets the end position of the line including the line break.
     */
    public $EndIncludingLineBreak;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * Gets the line span not including the line break.
     */
    public $Span;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * Gets the line span including the line break.
     */
    public $SpanIncludingLineBreak;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Creates a  instance.
     * @param \Microsoft\CodeAnalysis\Text\SourceText $text The source text.
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span The span of the line.
     * @return \Microsoft\CodeAnalysis\Text\TextLine An instance of .
     */
    public static function FromSpan($text, $span) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Microsoft\CodeAnalysis\Text\TextLine $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
