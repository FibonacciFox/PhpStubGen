<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFileStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A seekable stream backed by a file on the file system.
 */
class SKFileStream extends \SkiaSharp\SKStreamAsset
{
    /**
     * @var bool
     * Gets a value indicating whether the file could be opened.
     */
    public $IsValid;

    /**
     * Determines whether the specified path is supported by a .
     * @param string $path The path to check.
     * @return bool Returns  if the path is supported, otherwise .
     */
    public static function IsPathSupported($path) {}

    /**
     * Opens a read-only stream to the specified file.
     * @param string $path The path to the file to open.
     * @return \SkiaSharp\SKStreamAsset Returns a stream that contains the file contents.
     */
    public static function OpenStream($path) {}

}
