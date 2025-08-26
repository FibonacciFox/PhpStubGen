<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.TextSpan
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents span within text.
 */
class TextSpan extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Text\TextPoint
     */
    public $Start;

    /**
     * @var \Devsense\PHP\Text\TextPoint
     */
    public $End;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var bool
     */
    public $IsEmpty;

    /**
     * @var \Devsense\PHP\Text\ILineBreaks
     */
    public $LineBreaks;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $Span;

    /**
     * @var int
     */
    public $FirstLine;

    /**
     * @var int
     */
    public $LastLine;

    /**
     * @var int
     */
    public $FirstColumn;

    /**
     * @var int
     */
    public $LastColumn;

    /**
     * @method bool Contains(\Devsense\PHP\Text\TextPoint $point)
     * @method bool Contains(\Devsense\PHP\Text\Span $span)
     * @method bool Contains(\Devsense\PHP\Text\TextSpan $span)
     * @method bool OverlapsWith(\Devsense\PHP\Text\TextSpan $span)
     * @method bool IntersectsWith(\Devsense\PHP\Text\TextSpan $span)
     * @method bool Equals(\Devsense\PHP\Text\TextSpan $other)
     */
    /**
     * @param \Devsense\PHP\Text\TextSpan $left
     * @param \Devsense\PHP\Text\TextSpan $right
     * @return \Devsense\PHP\Text\TextSpan
     */
    public static function Combine($left, $right) {}

    /**
     * @param int $position
     * @return bool
     */
    public function Contains($position) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @return bool
     */
    public function OverlapsWith($span) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @return bool
     */
    public function IntersectsWith($span) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * Gets portion of document defined by this .
     * @param string $document
     * @return string
     */
    public function GetText($document) {}

}
