<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\PixelFormats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.PixelFormats.IPixel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A base interface for all pixels, defining the mandatory operations to be implemented by a pixel type.
 */
interface IPixel
{
    /**
     * Initializes the pixel instance from a generic ("scaled") .
     * @param \System\Numerics\Vector4 $vector The vector to load the pixel from.
     * @return void
     */
    public function FromScaledVector4($vector);

    /**
     * Expands the pixel into a generic ("scaled")  representation with values scaled and clamped between 0 and 1. The vector components are typically expanded in least to greatest significance order.
     * @return \System\Numerics\Vector4 The .
     */
    public function ToScaledVector4();

    /**
     * Initializes the pixel instance from a  which is specific to the current pixel type.
     * @param \System\Numerics\Vector4 $vector The vector to load the pixel from.
     * @return void
     */
    public function FromVector4($vector);

    /**
     * Expands the pixel into a  which is specific to the current pixel type. The vector components are typically expanded in least to greatest significance order.
     * @return \System\Numerics\Vector4 The .
     */
    public function ToVector4();

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Argb32 $source The  value.
     * @return void
     */
    public function FromArgb32($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Bgra5551 $source The  value.
     * @return void
     */
    public function FromBgra5551($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Bgr24 $source The  value.
     * @return void
     */
    public function FromBgr24($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Bgra32 $source The  value.
     * @return void
     */
    public function FromBgra32($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\L8 $source The  value.
     * @return void
     */
    public function FromL8($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\L16 $source The  value.
     * @return void
     */
    public function FromL16($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\La16 $source The  value.
     * @return void
     */
    public function FromLa16($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\La32 $source The  value.
     * @return void
     */
    public function FromLa32($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Rgb24 $source The  value.
     * @return void
     */
    public function FromRgb24($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Rgba32 $source The  value.
     * @return void
     */
    public function FromRgba32($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Rgb48 $source The  value.
     * @return void
     */
    public function FromRgb48($source);

    /**
     * Initializes the pixel instance from an  value.
     * @param \SixLabors\ImageSharp\PixelFormats\Rgba64 $source The  value.
     * @return void
     */
    public function FromRgba64($source);

}
