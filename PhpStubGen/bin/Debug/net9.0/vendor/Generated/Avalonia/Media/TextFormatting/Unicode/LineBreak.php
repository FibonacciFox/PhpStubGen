<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting\Unicode;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.Unicode.LineBreak
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Information about a potential line break position
 */
class LineBreak extends \System\ValueType
{
    /**
     * @var int
     * The break position, before any trailing whitespace
     */
    public $PositionMeasure;

    /**
     * @var int
     * The break position, after any trailing whitespace
     */
    public $PositionWrap;

    /**
     * @var bool
     * True if there should be a forced line break here
     */
    public $Required;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\Unicode\LineBreak $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
