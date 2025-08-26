<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKDynamicMemoryWStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A writeable, dynamically-sized, memory-based stream.
 */
class SKDynamicMemoryWStream extends \SkiaSharp\SKWStream
{
    /**
     * @method bool CopyTo(\SkiaSharp\SKWStream $dst)
     * @method bool CopyTo(\System\IO\Stream $dst)
     */
    /**
     * Returns a copy of the data written so far.
     * @return \SkiaSharp\SKData A copy of the data.
     */
    public function CopyToData() {}

    /**
     * Returns a read-only stream with the current data, and then resets the current stream.
     * @return \SkiaSharp\SKStreamAsset The stream with the data.
     */
    public function DetachAsStream() {}

    /**
     * Returns a  instance of the data in the current stream, and then resets the current stream.
     * @return \SkiaSharp\SKData Returns the  instance.
     */
    public function DetachAsData() {}

    /**
     * Copies the data from the current stream to a memory location.
     * @param \System\IntPtr $data The memory location to copy the data to.
     * @return void
     */
    public function CopyTo($data) {}

}
