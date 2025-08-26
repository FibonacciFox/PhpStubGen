<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.SkiaSharpExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SkiaSharpExtensions
{
    /**
     * @method \SkiaSharp\SKPoint ToSKPoint(\Avalonia\Vector $p)
     * @method \Avalonia\Media\FontStyle ToAvalonia(\SkiaSharp\SKFontStyleSlant $slant)
     */
    /**
     * @param \Avalonia\Media\Imaging\BitmapInterpolationMode $interpolationMode
     * @return \SkiaSharp\SKFilterQuality
     */
    public static function ToSKFilterQuality($interpolationMode) {}

    /**
     * @param \Avalonia\Media\Imaging\BitmapBlendingMode $blendingMode
     * @return \SkiaSharp\SKBlendMode
     */
    public static function ToSKBlendMode($blendingMode) {}

    /**
     * @param \Avalonia\Point $p
     * @return \SkiaSharp\SKPoint
     */
    public static function ToSKPoint($p) {}

    /**
     * @param \Avalonia\Rect $r
     * @return \SkiaSharp\SKRect
     */
    public static function ToSKRect($r) {}

    /**
     * @param \Avalonia\PixelRect $r
     * @return \SkiaSharp\SKRectI
     */
    public static function ToSKRectI($r) {}

    /**
     * @param \Avalonia\RoundedRect $r
     * @return \SkiaSharp\SKRoundRect
     */
    public static function ToSKRoundRect($r) {}

    /**
     * @param \SkiaSharp\SKRect $r
     * @return \Avalonia\Rect
     */
    public static function ToAvaloniaRect($r) {}

    /**
     * @param \SkiaSharp\SKRectI $r
     * @return \Avalonia\PixelRect
     */
    public static function ToAvaloniaPixelRect($r) {}

    /**
     * @param \Avalonia\Matrix $m
     * @return \SkiaSharp\SKMatrix
     */
    public static function ToSKMatrix($m) {}

    /**
     * @param \Avalonia\Media\Color $c
     * @return \SkiaSharp\SKColor
     */
    public static function ToSKColor($c) {}

    /**
     * @param \Avalonia\Platform\PixelFormat $fmt
     * @return \SkiaSharp\SKColorType
     */
    public static function ToSkColorType($fmt) {}

    /**
     * @param \SkiaSharp\SKColorType $fmt
     * @return \Avalonia\Platform\PixelFormat
     */
    public static function ToPixelFormat($fmt) {}

    /**
     * @param \Avalonia\Platform\AlphaFormat $fmt
     * @return \SkiaSharp\SKAlphaType
     */
    public static function ToSkAlphaType($fmt) {}

    /**
     * @param \SkiaSharp\SKAlphaType $fmt
     * @return \Avalonia\Platform\AlphaFormat
     */
    public static function ToAlphaFormat($fmt) {}

    /**
     * @param \Avalonia\Media\GradientSpreadMethod $m
     * @return \SkiaSharp\SKShaderTileMode
     */
    public static function ToSKShaderTileMode($m) {}

    /**
     * @param \Avalonia\Media\TextAlignment $a
     * @return \SkiaSharp\SKTextAlign
     */
    public static function ToSKTextAlign($a) {}

    /**
     * @param \Avalonia\Media\PenLineCap $cap
     * @return \SkiaSharp\SKStrokeCap
     */
    public static function ToSKStrokeCap($cap) {}

    /**
     * @param \Avalonia\Media\PenLineJoin $join
     * @return \SkiaSharp\SKStrokeJoin
     */
    public static function ToSKStrokeJoin($join) {}

    /**
     * @param \SkiaSharp\SKTextAlign $a
     * @return \Avalonia\Media\TextAlignment
     */
    public static function ToAvalonia($a) {}

    /**
     * @param \SkiaSharp\SKPath $src
     * @return \SkiaSharp\SKPath
     */
    public static function Clone($src) {}

}
