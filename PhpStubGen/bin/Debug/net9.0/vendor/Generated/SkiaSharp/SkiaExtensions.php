<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SkiaExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Convenience methods for .
 */
abstract class SkiaExtensions
{
    /**
     * @method int ToGlSizedFormat(\SkiaSharp\GRPixelConfig $config)
     * @method \SkiaSharp\SKColorSpaceTransferFn ToColorSpaceTransferFn(\SkiaSharp\SKNamedGamma $gamma)
     * @method \SkiaSharp\SKColorSpaceXyz ToColorSpaceXyz(\SkiaSharp\SKMatrix44 $matrix)
     */
    /**
     * Returns true if the pixel geometry is BGR.
     * @param \SkiaSharp\SKPixelGeometry $pg The pixel geometry to test.
     * @return bool
     */
    public static function IsBgr($pg) {}

    /**
     * Returns true if the pixel geometry is RGB.
     * @param \SkiaSharp\SKPixelGeometry $pg The pixel geometry to test.
     * @return bool
     */
    public static function IsRgb($pg) {}

    /**
     * Returns true if the pixel geometry is vertical.
     * @param \SkiaSharp\SKPixelGeometry $pg The pixel geometry to test.
     * @return bool
     */
    public static function IsVertical($pg) {}

    /**
     * Returns true if the pixel geometry is horizontal.
     * @param \SkiaSharp\SKPixelGeometry $pg The pixel geometry to test.
     * @return bool
     */
    public static function IsHorizontal($pg) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKEncoding $encoding To be added.
     * @return \SkiaSharp\SKTextEncoding To be added.
     */
    public static function ToTextEncoding($encoding) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorType $colorType To be added.
     * @return int To be added.
     */
    public static function GetBytesPerPixel($colorType) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorType $colorType To be added.
     * @param \SkiaSharp\SKAlphaType $alphaType To be added.
     * @return \SkiaSharp\SKAlphaType To be added.
     */
    public static function GetAlphaType($colorType, $alphaType = null) {}

    /**
     * Converts a  to the equivalent OpenGL sized format, if possible.
     * @param \SkiaSharp\SKColorType $colorType The  to convert.
     * @return int Returns the equivalent OpenGL sized format, or 0 if there is none.
     */
    public static function ToGlSizedFormat($colorType) {}

    /**
     * Converts a  to an equivalent , if possible.
     * @param \SkiaSharp\SKColorType $colorType The  to convert.
     * @return \SkiaSharp\GRPixelConfig Returns the equivalent , or  if there is none.
     */
    public static function ToPixelConfig($colorType) {}

    /**
     * Converts a  to an equivalent , if possible.
     * @param \SkiaSharp\GRPixelConfig $config The  to convert.
     * @return \SkiaSharp\SKColorType Returns the equivalent , or  if there is none.
     */
    public static function ToColorType($config) {}

    /**
     * Converts a  to an equivalent .
     * @param \SkiaSharp\SKBitmapResizeMethod $method The  to convert.
     * @return \SkiaSharp\SKFilterQuality Returns the equivalent .
     */
    public static function ToFilterQuality($method) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorSpaceRenderTargetGamma $gamma To be added.
     * @return \SkiaSharp\SKColorSpaceTransferFn To be added.
     */
    public static function ToColorSpaceTransferFn($gamma) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorSpaceGamut $gamut To be added.
     * @return \SkiaSharp\SKColorSpaceXyz To be added.
     */
    public static function ToColorSpaceXyz($gamut) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKDisplacementMapEffectChannelSelectorType $channelSelectorType To be added.
     * @return \SkiaSharp\SKColorChannel To be added.
     */
    public static function ToColorChannel($channelSelectorType) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKMatrixConvolutionTileMode $tileMode To be added.
     * @return \SkiaSharp\SKShaderTileMode To be added.
     */
    public static function ToShaderTileMode($tileMode) {}

}
