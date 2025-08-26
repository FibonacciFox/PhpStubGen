<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.RenderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RenderOptions extends \System\ValueType
{
    /**
     * @var \Avalonia\Media\Imaging\BitmapInterpolationMode
     */
    public $BitmapInterpolationMode;

    /**
     * @var \Avalonia\Media\EdgeMode
     */
    public $EdgeMode;

    /**
     * @var \Avalonia\Media\TextRenderingMode
     */
    public $TextRenderingMode;

    /**
     * @var \Avalonia\Media\Imaging\BitmapBlendingMode
     */
    public $BitmapBlendingMode;

    /**
     * @method bool Equals(\Avalonia\Media\RenderOptions $other)
     */
    /**
     * Gets the value of the BitmapInterpolationMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @return \Avalonia\Media\Imaging\BitmapInterpolationMode The value.
     */
    public static function GetBitmapInterpolationMode($visual) {}

    /**
     * Sets the value of the BitmapInterpolationMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $value The value.
     * @return void
     */
    public static function SetBitmapInterpolationMode($visual, $value) {}

    /**
     * Gets the value of the BitmapBlendingMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @return \Avalonia\Media\Imaging\BitmapBlendingMode The value.
     */
    public static function GetBitmapBlendingMode($visual) {}

    /**
     * Sets the value of the BitmapBlendingMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @param \Avalonia\Media\Imaging\BitmapBlendingMode $value The left value.
     * @return void
     */
    public static function SetBitmapBlendingMode($visual, $value) {}

    /**
     * Gets the value of the EdgeMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @return \Avalonia\Media\EdgeMode The value.
     */
    public static function GetEdgeMode($visual) {}

    /**
     * Sets the value of the EdgeMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @param \Avalonia\Media\EdgeMode $value The value.
     * @return void
     */
    public static function SetEdgeMode($visual, $value) {}

    /**
     * Gets the value of the TextRenderingMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @return \Avalonia\Media\TextRenderingMode The value.
     */
    public static function GetTextRenderingMode($visual) {}

    /**
     * Sets the value of the TextRenderingMode attached property for a visual.
     * @param \Avalonia\Visual $visual The control.
     * @param \Avalonia\Media\TextRenderingMode $value The value.
     * @return void
     */
    public static function SetTextRenderingMode($visual, $value) {}

    /**
     * @param \Avalonia\Media\RenderOptions $other
     * @return \Avalonia\Media\RenderOptions
     */
    public function MergeWith($other) {}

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
