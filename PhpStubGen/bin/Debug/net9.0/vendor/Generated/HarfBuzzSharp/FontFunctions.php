<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.FontFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FontFunctions extends \HarfBuzzSharp\NativeObject
{
    /**
     * @var \HarfBuzzSharp\FontFunctions
     */
    public static $Empty;

    /**
     * @var bool
     */
    public $IsImmutable;

    /**
     * @return void
     */
    public function MakeImmutable() {}

    /**
     * @param \HarfBuzzSharp\FontExtentsDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetHorizontalFontExtentsDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\FontExtentsDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetVerticalFontExtentsDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\NominalGlyphDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetNominalGlyphDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\NominalGlyphsDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetNominalGlyphsDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\VariationGlyphDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetVariationGlyphDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphAdvanceDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetHorizontalGlyphAdvanceDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphAdvanceDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetVerticalGlyphAdvanceDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphAdvancesDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetHorizontalGlyphAdvancesDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphAdvancesDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetVerticalGlyphAdvancesDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphOriginDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetHorizontalGlyphOriginDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphOriginDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetVerticalGlyphOriginDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphKerningDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetHorizontalGlyphKerningDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphExtentsDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetGlyphExtentsDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphContourPointDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetGlyphContourPointDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphNameDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetGlyphNameDelegate($del, $destroy = null) {}

    /**
     * @param \HarfBuzzSharp\GlyphFromNameDelegate $del
     * @param \HarfBuzzSharp\ReleaseDelegate $destroy
     * @return void
     */
    public function SetGlyphFromNameDelegate($del, $destroy = null) {}

}
