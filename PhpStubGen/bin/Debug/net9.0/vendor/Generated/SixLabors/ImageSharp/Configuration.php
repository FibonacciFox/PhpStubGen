<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Configuration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides configuration which allows altering default behaviour or extending the library.
 */
class Configuration
{
    /**
     * @var \SixLabors\ImageSharp\Configuration
     * Gets the default  instance.
     */
    public static $Default;

    /**
     * @var int
     * Gets or sets the maximum number of concurrent tasks enabled in ImageSharp algorithms configured with this  instance. Initialized with  by default.
     */
    public $MaxDegreeOfParallelism;

    /**
     * @var int
     * Gets or sets the size of the buffer to use when working with streams. Intitialized with  by default.
     */
    public $StreamProcessingBufferSize;

    /**
     * @var \SixLabors\ImageSharp\ReadOrigin
     * Gets or sets the position in a stream to use for reading when using a seekable stream as an image data source.
     */
    public $ReadOrigin;

    /**
     * @var \SixLabors\ImageSharp\Formats\ImageFormatManager
     * Gets or sets the  that is currently in use.
     */
    public $ImageFormatsManager;

    /**
     * @var \SixLabors\ImageSharp\Memory\MemoryAllocator
     * Gets or sets the  that is currently in use.
     */
    public $MemoryAllocator;

    /**
     * Registers a new format provider.
     * @param \SixLabors\ImageSharp\IConfigurationModule $configuration The configuration provider to call configure on.
     * @return void
     */
    public function Configure($configuration) {}

    /**
     * Creates a shallow copy of the .
     * @return \SixLabors\ImageSharp\Configuration A new configuration instance.
     */
    public function Clone() {}

}
