<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.Span
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents text span.
 */
class Span extends \System\ValueType
{
    /**
     * @var int
     */
    public $Start;

    /**
     * @var int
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
     * @var bool
     * Gets value determining whether this span represents a valid span.
     */
    public $IsValid;

    /**
     * @var \Devsense\PHP\Text\Span
     * Gets representation of an invalid span.
     */
    public static $Invalid;

    /**
     * @method bool Contains(\Devsense\PHP\Text\Span $span)
     * @method \Devsense\PHP\Text\Span Slice(int $offset, int $count)
     * @method bool Equals(\Devsense\PHP\Text\Span $other)
     */
    /**
     * @param int $start
     * @param int $end
     * @return \Devsense\PHP\Text\Span
     */
    public static function FromBounds($start, $end) {}

    /**
     * @param \Devsense\PHP\Text\Span $left
     * @param \Devsense\PHP\Text\Span $right
     * @return \Devsense\PHP\Text\Span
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
     * Gets portion of document defined by this .
     * @param string $document
     * @return string
     */
    public function GetText($document) {}

    /**
     * @param int $offset
     * @return \Devsense\PHP\Text\Span
     */
    public function Slice($offset) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return string
     */
    public function ToString() {}

}
