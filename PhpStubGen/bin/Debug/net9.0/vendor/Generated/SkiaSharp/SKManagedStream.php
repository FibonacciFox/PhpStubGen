<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKManagedStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wraps a  into a  (a seekable, rewindable Skia stream)
 */
class SKManagedStream extends \SkiaSharp\SKAbstractManagedStream
{
    /**
     * Copy the contents of this stream into the destination stream.
     * @param \SkiaSharp\SKWStream $destination The destination stream.
     * @return int Returns the number of bytes that were copied.
     */
    public function CopyTo($destination) {}

    /**
     * Copies the contents of this stream into a new memory stream.
     * @return \SkiaSharp\SKStreamAsset Returns the new memory stream.
     */
    public function ToMemoryStream() {}

}
