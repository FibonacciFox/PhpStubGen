<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKSurfaceProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes properties and constraints of a given .
 */
class SKSurfaceProperties extends \SkiaSharp\SKObject
{
    /**
     * @var \SkiaSharp\SKSurfacePropsFlags
     * Gets or sets the flags.
     */
    public $Flags;

    /**
     * @var \SkiaSharp\SKPixelGeometry
     * Gets or sets the LCD geometry of each pixel on the surface.
     */
    public $PixelGeometry;

    /**
     * @var bool
     * Gets a value indicating whether the surface should use device independent fonts.
     */
    public $IsUseDeviceIndependentFonts;

}
