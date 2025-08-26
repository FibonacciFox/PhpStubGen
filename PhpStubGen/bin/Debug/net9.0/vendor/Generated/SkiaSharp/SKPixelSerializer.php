<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPixelSerializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a mechanism for serializing pixels.
 */
abstract class SKPixelSerializer extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * Determines whether the serializer wants to use the specified encoded data instead of encoding a new version.
     * @param \System\IntPtr $data The encoded data buffer.
     * @param int $length The length of the encoded data buffer.
     * @return bool Returns  if the specified encoded data should be used, otherwise  to serialize another version.
     */
    public function UseEncodedData($data, $length) {}

    /**
     * Encode the specified pixel data.
     * @param \SkiaSharp\SKPixmap $pixmap The pixel data to encode.
     * @return \SkiaSharp\SKData Returns the encoded pixel data, or  if the raw pixels should be used.
     */
    public function Encode($pixmap) {}

}
