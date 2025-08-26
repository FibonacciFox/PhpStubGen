<?php
declare(strict_types=1);

namespace Devsense\PHP\Text;

/**
 * Stub generated from .NET type Devsense.PHP.Text.TextPoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents position within text.
 */
class TextPoint extends \System\ValueType
{
    /**
     * @var \Devsense\PHP\Text\ILineBreaks
     */
    public $LineBreaks;

    /**
     * @var int
     */
    public $Position;

    /**
     * @var int
     */
    public $Line;

    /**
     * @var int
     */
    public $Column;

    /**
     * @method bool Equals(\Devsense\PHP\Text\TextPoint $other)
     */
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
     * @param int $offset
     * @return \Devsense\PHP\Text\TextPoint
     */
    public function Add($offset) {}

    /**
     * @param int $offset
     * @return \Devsense\PHP\Text\TextPoint
     */
    public function Subtract($offset) {}

    /**
     * @param \Devsense\PHP\Text\TextPoint $other
     * @return int
     */
    public function CompareTo($other) {}

}
