<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKData
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  holds an immutable data buffer.
 */
class SKData extends \SkiaSharp\SKObject implements \SkiaSharp\ISKNonVirtualReferenceCounted
{
    /**
     * @var \SkiaSharp\SKData
     * Gets a reference to the empty data instance.
     */
    public static $Empty;

    /**
     * @var bool
     * Gets a value indicating whether or not the data is empty.
     */
    public $IsEmpty;

    /**
     * @var int
     * Gets the size of this data object in bytes.
     */
    public $Size;

    /**
     * @var \System\IntPtr
     * Gets a pointer to the data wrapped by this .
     */
    public $Data;

    /**
     * @method \SkiaSharp\SKData CreateCopy(\System\IntPtr $bytes, int $length)
     * @method \SkiaSharp\SKData CreateCopy(\System\IntPtr $bytes, int $length)
     * @method \SkiaSharp\SKData CreateCopy(\System\IntPtr $bytes, int $length)
     * @method \SkiaSharp\SKData CreateCopy(array $bytes, int $length)
     * @method \SkiaSharp\SKData Create(int $size)
     * @method \SkiaSharp\SKData Create(int $size)
     * @method \SkiaSharp\SKData Create(string $filename)
     * @method \SkiaSharp\SKData Create(\System\IO\Stream $stream)
     * @method \SkiaSharp\SKData Create(\System\IO\Stream $stream, int $length)
     * @method \SkiaSharp\SKData Create(\System\IO\Stream $stream, int $length)
     * @method \SkiaSharp\SKData Create(\System\IO\Stream $stream, int $length)
     * @method \SkiaSharp\SKData Create(\SkiaSharp\SKStream $stream)
     * @method \SkiaSharp\SKData Create(\SkiaSharp\SKStream $stream, int $length)
     * @method \SkiaSharp\SKData Create(\SkiaSharp\SKStream $stream, int $length)
     * @method \SkiaSharp\SKData Create(\SkiaSharp\SKStream $stream, int $length)
     * @method \SkiaSharp\SKData Create(\System\IntPtr $address, int $length)
     * @method \SkiaSharp\SKData Create(\System\IntPtr $address, int $length, \SkiaSharp\SKDataReleaseDelegate $releaseProc)
     * @method \SkiaSharp\SKData Create(\System\IntPtr $address, int $length, \SkiaSharp\SKDataReleaseDelegate $releaseProc, \System\Object $context)
     * @method \System\IO\Stream AsStream(bool $streamDisposesData)
     */
    /**
     * Returns a new  instance with a copy of the provided byte array.
     * @param array $bytes The array of bytes that will be copied.
     * @return \SkiaSharp\SKData Returns the new  instance with a copy of the data.
     */
    public static function CreateCopy($bytes) {}

    /**
     * Returns a new  instance with uninitialized data.
     * @param int $size The size of the data buffer to create.
     * @return \SkiaSharp\SKData Returns the new  instance.
     */
    public static function Create($size) {}

    /**
     * Creates a new  that points to a slice in this .
     * @param int $offset The offset of the data.
     * @param int $length The length for the new .
     * @return \SkiaSharp\SKData
     */
    public function Subset($offset, $length) {}

    /**
     * Copies the data object into a byte array.
     * @return array Returns the byte array of the data.
     */
    public function ToArray() {}

    /**
     * Wraps the  as a .
     * @return \System\IO\Stream Returns the new .
     */
    public function AsStream() {}

    /**
     * Saves the buffer into the provided stream.
     * @param \System\IO\Stream $target The stream to save the data into.
     * @return void
     */
    public function SaveTo($target) {}

    /**
     * @return void
     */
    public function ReferenceNative() {}

    /**
     * @return void
     */
    public function UnreferenceNative() {}

}
