<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Tga;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Tga.TgaEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image encoder for writing an image to a stream as a targa truevision image.
 */
class TgaEncoder implements \SixLabors\ImageSharp\Formats\IImageEncoder, \SixLabors\ImageSharp\Formats\Tga\ITgaEncoderOptions
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Tga\TgaCompression
     * Gets or sets a value indicating whether no compression or run length compression should be used.
     */
    public $Compression;

    /**
     * @return \SixLabors\ImageSharp\Formats\Tga\TgaCompression
     */
    public function get_Compression() {}

}
