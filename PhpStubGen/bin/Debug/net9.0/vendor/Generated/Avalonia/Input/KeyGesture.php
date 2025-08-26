<?php
declare(strict_types=1);

namespace Avalonia\Input;

/**
 * Stub generated from .NET type Avalonia.Input.KeyGesture
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a keyboard input combination.
 */
class KeyGesture implements \System\IFormattable
{
    /**
     * @var \Avalonia\Input\Key
     */
    public $Key;

    /**
     * @var \Avalonia\Input\KeyModifiers
     */
    public $KeyModifiers;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method string ToString(string $format, \System\IFormatProvider $formatProvider)
     */
    /**
     * @param \Avalonia\Input\KeyGesture $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param string $gesture
     * @return \Avalonia\Input\KeyGesture
     */
    public static function Parse($gesture) {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Avalonia\Input\KeyEventArgs $keyEvent
     * @return bool
     */
    public function Matches($keyEvent) {}

}
