<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.ImageFrame
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a pixel-agnostic image frame containing all pixel data and . In case of animated formats like gif, it contains the single frame in a animation. In all other cases it is the only frame of the image.
 */
abstract class ImageFrame implements \SixLabors\ImageSharp\Advanced\IConfigurationProvider, \System\IDisposable
{
    /**
     * @var int
     * Gets the width.
     */
    public $Width;

    /**
     * @var int
     * Gets the height.
     */
    public $Height;

    /**
     * @var \SixLabors\ImageSharp\Metadata\ImageFrameMetadata
     * Gets the metadata of the frame.
     */
    public $Metadata;

    /**
     * Gets the size of the frame.
     * @return \SixLabors\ImageSharp\Size The
     */
    public function Size() {}

    /**
     * Gets the bounds of the frame.
     * @return \SixLabors\ImageSharp\Rectangle The
     */
    public function Bounds() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \SixLabors\ImageSharp\Configuration
     */
    public function get_Configuration() {}

}
