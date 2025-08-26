<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKTextBlobBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A builder object that is used to create a .
 */
class SKTextBlobBuilder extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @method void AddRun(\SkiaSharp\SKPaint $font, float $x, float $y, array $glyphs, string $text, array $clusters)
     * @method void AddRun(\SkiaSharp\SKPaint $font, float $x, float $y, array $glyphs, string $text, array $clusters, \SkiaSharp\SKRect $bounds)
     * @method void AddRun(\SkiaSharp\SKPaint $font, float $x, float $y, array $glyphs, \SkiaSharp\SKRect $bounds)
     * @method void AddRun(\SkiaSharp\SKPaint $font, float $x, float $y, array $glyphs, array $text, array $clusters)
     * @method void AddRun(\SkiaSharp\SKPaint $font, float $x, float $y, array $glyphs, array $text, array $clusters, \SkiaSharp\SKRect $bounds)
     * @method void AddHorizontalRun(\SkiaSharp\SKPaint $font, float $y, array $glyphs, array $positions, string $text, array $clusters)
     * @method void AddHorizontalRun(\SkiaSharp\SKPaint $font, float $y, array $glyphs, array $positions, string $text, array $clusters, \SkiaSharp\SKRect $bounds)
     * @method void AddHorizontalRun(\SkiaSharp\SKPaint $font, float $y, array $glyphs, array $positions, \SkiaSharp\SKRect $bounds)
     * @method void AddHorizontalRun(\SkiaSharp\SKPaint $font, float $y, array $glyphs, array $positions, array $text, array $clusters)
     * @method void AddHorizontalRun(\SkiaSharp\SKPaint $font, float $y, array $glyphs, array $positions, array $text, array $clusters, \SkiaSharp\SKRect $bounds)
     * @method void AddPositionedRun(\SkiaSharp\SKPaint $font, array $glyphs, array $positions, string $text, array $clusters)
     * @method void AddPositionedRun(\SkiaSharp\SKPaint $font, array $glyphs, array $positions, string $text, array $clusters, \SkiaSharp\SKRect $bounds)
     * @method void AddPositionedRun(\SkiaSharp\SKPaint $font, array $glyphs, array $positions, \SkiaSharp\SKRect $bounds)
     * @method void AddPositionedRun(\SkiaSharp\SKPaint $font, array $glyphs, array $positions, array $text, array $clusters)
     * @method void AddPositionedRun(\SkiaSharp\SKPaint $font, array $glyphs, array $positions, array $text, array $clusters, \SkiaSharp\SKRect $bounds)
     * @method \SkiaSharp\SKRunBuffer AllocateRun(\SkiaSharp\SKPaint $font, int $count, float $x, float $y, int $textByteCount)
     * @method \SkiaSharp\SKHorizontalRunBuffer AllocateHorizontalRun(\SkiaSharp\SKPaint $font, int $count, float $y, int $textByteCount)
     * @method \SkiaSharp\SKPositionedRunBuffer AllocatePositionedRun(\SkiaSharp\SKPaint $font, int $count, int $textByteCount)
     */
    /**
     * Create the  from all the added runs.
     * @return \SkiaSharp\SKTextBlob Returns the new  if there were runs, otherwise .
     */
    public function Build() {}

    /**
     * To be added.
     * @param \SkiaSharp\SKFont $font To be added.
     * @param int $count To be added.
     * @return \SkiaSharp\SKRotationScaleRunBuffer To be added.
     */
    public function AllocateRotationScaleRun($font, $count) {}

    /**
     * Adds a new deafult-positioned run to the builder.
     * @param \SkiaSharp\SKPaint $font The font to be used for this run.
     * @param float $x The x-position of the origin of this run.
     * @param float $y The y-position of the origin of this run.
     * @param array $glyphs The glyphs for this run.
     * @return void
     */
    public function AddRun($font, $x, $y, $glyphs) {}

    /**
     * Adds a new horizontally-positioned run to the builder.
     * @param \SkiaSharp\SKPaint $font The font to be used for this run.
     * @param float $y The vertical offset within the blob.
     * @param array $glyphs The glyphs for this run.
     * @param array $positions The horizontal positions of each glyph.
     * @return void
     */
    public function AddHorizontalRun($font, $y, $glyphs, $positions) {}

    /**
     * Adds a new fully-positioned run to the builder.
     * @param \SkiaSharp\SKPaint $font The font to be used for this run.
     * @param array $glyphs The glyphs for this run.
     * @param array $positions The positions of each glyph.
     * @return void
     */
    public function AddPositionedRun($font, $glyphs, $positions) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKPaint $font To be added.
     * @param int $count To be added.
     * @param float $x To be added.
     * @param float $y To be added.
     * @return \SkiaSharp\SKRunBuffer To be added.
     */
    public function AllocateRun($font, $count, $x, $y) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKPaint $font To be added.
     * @param int $count To be added.
     * @param float $y To be added.
     * @return \SkiaSharp\SKHorizontalRunBuffer To be added.
     */
    public function AllocateHorizontalRun($font, $count, $y) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKPaint $font To be added.
     * @param int $count To be added.
     * @return \SkiaSharp\SKPositionedRunBuffer To be added.
     */
    public function AllocatePositionedRun($font, $count) {}

}
