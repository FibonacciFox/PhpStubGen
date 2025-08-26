<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColorTable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds a premultiplied color table for indexed 8-bit bitmaps.
 */
class SKColorTable extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted, \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var int
     * Gets the number of colors in the lookup table.
     */
    public $Count;

    /**
     * @var array
     * Gets a copy of the premultiplied colors in the color table.
     */
    public $Colors;

    /**
     * @var array
     * Gets a copy of the unpremultiplied colors in the color table.
     */
    public $UnPreMultipledColors;

    /**
     * Returns the unpremultiplied color at the specified index.
     * @param int $index The index of the color to get.
     * @return \SkiaSharp\SKColor Returns the unpremultiplied color.
     */
    public function GetUnPreMultipliedColor($index) {}

    /**
     * Returns an unmanaged pointer to the color lookup table.
     * @return \System\IntPtr
     */
    public function ReadColors() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
