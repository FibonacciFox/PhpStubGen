<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.BoxShadows
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoxShadows extends \System\ValueType
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $HasInsetShadows;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Avalonia\Media\BoxShadows\BoxShadowsEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param string $s
     * @return \Avalonia\Media\BoxShadows
     */
    public static function Parse($s) {}

    /**
     * @param \Avalonia\Media\BoxShadows $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
