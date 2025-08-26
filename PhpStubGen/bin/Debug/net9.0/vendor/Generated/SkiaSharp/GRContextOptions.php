<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRContextOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the collection of options for the construction of a context.
 */
class GRContextOptions
{
    /**
     * @var bool
     * Gets or sets a value indicating whether to avoid allocating stencil buffers.
     */
    public $AvoidStencilBuffers;

    /**
     * @var int
     * To be added.
     */
    public $RuntimeProgramCacheSize;

    /**
     * @var int
     * Gets or sets the maximum size of cache textures used for the SkiaSharp Glyph cache.
     */
    public $GlyphCacheTextureMaximumBytes;

    /**
     * @var bool
     * Gets or sets a value indicating whether to allow path mask textures to be cached.
     */
    public $AllowPathMaskCaching;

    /**
     * @var bool
     * Gets or sets a value indicating whether to construct mipmaps manually, via repeated downsampling draw-calls.
     */
    public $DoManualMipmapping;

    /**
     * @var int
     * Gets or sets the threshold, in bytes, above which a buffer mapping API will be used to map vertex and index buffers to CPU memory in order to update them.
     */
    public $BufferMapThreshold;

}
