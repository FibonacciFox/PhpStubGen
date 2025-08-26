<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextRunBounds
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The bounding rectangle of text run
 */
class TextRunBounds extends \System\ValueType
{
    /**
     * @var int
     * First text source character index of text run
     */
    public $TextSourceCharacterIndex;

    /**
     * @var int
     * character length of bounded text run
     */
    public $Length;

    /**
     * @var \Avalonia\Rect
     * Text run bounding rectangle
     */
    public $Rectangle;

    /**
     * @var \Avalonia\Media\TextFormatting\TextRun
     * text run
     */
    public $TextRun;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\TextRunBounds $other)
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
