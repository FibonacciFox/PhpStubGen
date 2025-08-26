<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.FontFeature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Font feature
 */
class FontFeature
{
    /**
     * @var string
     * Gets or sets the tag.
     */
    public $Tag;

    /**
     * @var int
     * Gets or sets the value.
     */
    public $Value;

    /**
     * @var int
     * Gets or sets the start.
     */
    public $Start;

    /**
     * @var int
     * Gets or sets the end.
     */
    public $End;

    /**
     * @method bool Equals(\Avalonia\Media\FontFeature $other)
     */
    /**
     * Parses a string to return a . Syntax is the following:  Syntax Value Start End  Setting value:     kern 1 0 ∞ Turn feature on +kern 1 0 ∞ Turn feature on -kern 0 0 ∞ Turn feature off kern=0 0 0 ∞ Turn feature off kern=1 1 0 ∞ Turn feature on aalt=2 2 0 ∞ Choose 2nd alternate Setting index:     kern[] 1 0 ∞ Turn feature on kern[:] 1 0 ∞ Turn feature on kern[5:] 1 5 ∞ Turn feature on, partial kern[:5] 1 0 5 Turn feature on, partial kern[3:5] 1 3 5 Turn feature on, range kern[3] 1 3 3+1 Turn feature on, single char Mixing it all:     aalt[3:5]=2 2 3 5 Turn 2nd alternate on for range
     * @param string $s The string.
     * @return \Avalonia\Media\FontFeature The .
     */
    public static function Parse($s) {}

    /**
     * Gets a string representation of the .
     * @return string The string representation.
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

    /**
     * @return \Avalonia\Media\FontFeature
     */
    public function _Clone__() {}

}
