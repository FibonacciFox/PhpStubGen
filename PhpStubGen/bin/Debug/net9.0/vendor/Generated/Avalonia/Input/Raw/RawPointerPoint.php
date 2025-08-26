<?php
declare(strict_types=1);

namespace Avalonia\Input\Raw;

/**
 * Stub generated from .NET type Avalonia.Input.Raw.RawPointerPoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RawPointerPoint extends \System\ValueType
{
    /**
     * @var \Avalonia\Point
     * Pointer position, in client DIPs.
     */
    public $Position;

    /**
     * @var float
     */
    public $Twist;

    /**
     * @var float
     */
    public $Pressure;

    /**
     * @var float
     */
    public $XTilt;

    /**
     * @var float
     */
    public $YTilt;

    /**
     * @var \Avalonia\Rect
     */
    public $ContactRect;

    /**
     * @method bool Equals(\Avalonia\Input\Raw\RawPointerPoint $other)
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
