<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPath.Iterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Iterator extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @method \SkiaSharp\SKPathVerb Next(array $points, bool $doConsumeDegenerates, bool $exact)
     */
    /**
     * @param array $points
     * @return \SkiaSharp\SKPathVerb
     */
    public function Next($points) {}

    /**
     * @return float
     */
    public function ConicWeight() {}

    /**
     * @return bool
     */
    public function IsCloseLine() {}

    /**
     * @return bool
     */
    public function IsCloseContour() {}

}
