<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.TextHitTestResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a hit test result from a .
 */
class TextHitTestResult extends \System\ValueType
{
    /**
     * @var \Avalonia\Media\CharacterHit
     * Gets the character hit of the hit test result.
     */
    public $CharacterHit;

    /**
     * @var bool
     * Gets a value indicating whether the point is inside the bounds of the text.
     */
    public $IsInside;

    /**
     * @var int
     * Gets the index of the hit character in the text.
     */
    public $TextPosition;

    /**
     * @var bool
     * Gets a value indicating whether the hit is on the trailing edge of the character.
     */
    public $IsTrailing;

    /**
     * @method bool Equals(\Avalonia\Media\TextHitTestResult $other)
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
