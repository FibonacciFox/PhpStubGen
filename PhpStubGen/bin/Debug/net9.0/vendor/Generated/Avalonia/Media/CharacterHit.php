<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.CharacterHit
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents information about a character hit within a glyph run.
 */
class CharacterHit extends \System\ValueType
{
    /**
     * @var int
     * Gets the index of the first character that got hit.
     */
    public $FirstCharacterIndex;

    /**
     * @var int
     * Gets the trailing length value for the character that got hit.
     */
    public $TrailingLength;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\Media\CharacterHit $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
