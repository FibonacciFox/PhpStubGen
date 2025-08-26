<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKTextBlob
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents multiple text runs of glyphs and positions.
 */
class SKTextBlob extends \SkiaSharp\SKObject implements \SkiaSharp\ISKNonVirtualReferenceCounted, \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var \SkiaSharp\SKRect
     * Gets the conservative blob bounding box.
     */
    public $Bounds;

    /**
     * @var int
     * Gets the unique, non-zero value representing the text blob.
     */
    public $UniqueId;

    /**
     * @method \SkiaSharp\SKTextBlob Create(\System\IntPtr $text, int $length, \SkiaSharp\SKTextEncoding $encoding, \SkiaSharp\SKFont $font, \SkiaSharp\SKPoint $origin)
     * @method \SkiaSharp\SKTextBlob CreatePathPositioned(\System\IntPtr $text, int $length, \SkiaSharp\SKTextEncoding $encoding, \SkiaSharp\SKFont $font, \SkiaSharp\SKPath $path, \SkiaSharp\SKTextAlign $textAlign, \SkiaSharp\SKPoint $origin)
     */
    /**
     * To be added.
     * @param string $text To be added.
     * @param \SkiaSharp\SKFont $font To be added.
     * @param \SkiaSharp\SKPoint $origin To be added.
     * @return \SkiaSharp\SKTextBlob To be added.
     */
    public static function Create($text, $font, $origin = null) {}

    /**
     * To be added.
     * @param string $text To be added.
     * @param \SkiaSharp\SKFont $font To be added.
     * @param \SkiaSharp\SKPath $path To be added.
     * @param \SkiaSharp\SKTextAlign $textAlign To be added.
     * @param \SkiaSharp\SKPoint $origin To be added.
     * @return \SkiaSharp\SKTextBlob To be added.
     */
    public static function CreatePathPositioned($text, $font, $path, $textAlign = null, $origin = null) {}

    /**
     * To be added.
     * @param float $upperBounds To be added.
     * @param float $lowerBounds To be added.
     * @param \SkiaSharp\SKPaint $paint To be added.
     * @return array To be added.
     */
    public function GetIntercepts($upperBounds, $lowerBounds, $paint = null) {}

    /**
     * To be added.
     * @param float $upperBounds To be added.
     * @param float $lowerBounds To be added.
     * @param \SkiaSharp\SKPaint $paint To be added.
     * @return int To be added.
     */
    public function CountIntercepts($upperBounds, $lowerBounds, $paint = null) {}

    /**
     * @return void
     */
    public function ReferenceNative() {}

    /**
     * @return void
     */
    public function UnreferenceNative() {}

}
