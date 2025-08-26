<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.BoxShadow
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoxShadow extends \System\ValueType
{
    /**
     * @var float
     */
    public $OffsetX;

    /**
     * @var float
     */
    public $OffsetY;

    /**
     * @var float
     */
    public $Blur;

    /**
     * @var float
     */
    public $Spread;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Color;

    /**
     * @var bool
     */
    public $IsInset;

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param string $s
     * @return \Avalonia\Media\BoxShadow
     */
    public static function Parse($s) {}

}
