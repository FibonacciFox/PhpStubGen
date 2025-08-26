<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPath.RawIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RawIterator extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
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
     * @return \SkiaSharp\SKPathVerb
     */
    public function Peek() {}

}
