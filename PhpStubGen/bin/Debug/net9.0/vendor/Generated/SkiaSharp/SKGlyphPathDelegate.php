<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKGlyphPathDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * To be added.
 */
class SKGlyphPathDelegate extends \System\MulticastDelegate
{
    /**
     * @param \SkiaSharp\SKPath $path
     * @param \SkiaSharp\SKMatrix $matrix
     * @return void
     */
    public function Invoke($path, $matrix) {}

    /**
     * @param \SkiaSharp\SKPath $path
     * @param \SkiaSharp\SKMatrix $matrix
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($path, $matrix, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
