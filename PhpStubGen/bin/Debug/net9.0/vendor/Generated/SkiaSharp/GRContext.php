<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an underlying backend 3D API context.
 */
class GRContext extends \SkiaSharp\GRRecordingContext
{
    /**
     * @var \SkiaSharp\GRBackend
     * Gets the backend that this context is wrapping.
     */
    public $Backend;

    /**
     * @var bool
     * To be added.
     */
    public $IsAbandoned;

    /**
     * @method \SkiaSharp\GRContext Create(\SkiaSharp\GRBackend $backend, \SkiaSharp\GRGlInterface $backendContext)
     * @method \SkiaSharp\GRContext Create(\SkiaSharp\GRBackend $backend, \System\IntPtr $backendContext)
     * @method \SkiaSharp\GRContext CreateGl(\SkiaSharp\GRGlInterface $backendContext)
     * @method \SkiaSharp\GRContext CreateGl(\SkiaSharp\GRContextOptions $options)
     * @method \SkiaSharp\GRContext CreateGl(\SkiaSharp\GRGlInterface $backendContext, \SkiaSharp\GRContextOptions $options)
     * @method \SkiaSharp\GRContext CreateVulkan(\SkiaSharp\GRVkBackendContext $backendContext, \SkiaSharp\GRContextOptions $options)
     * @method void ResetContext(\SkiaSharp\GRBackendState $state)
     * @method void ResetContext(int $state)
     * @method void Flush(bool $submit, bool $synchronous)
     * @method void PurgeUnlockedResources(int $bytesToPurge, bool $preferScratchResources)
     */
    /**
     * Creates a  for a backend context using the default interface for the specified backend.
     * @param \SkiaSharp\GRBackend $backend The backend to use.
     * @return \SkiaSharp\GRContext Returns the new  if one was created, otherwise .
     */
    public static function Create($backend) {}

    /**
     * Creates a  for an OpenGL context.
     * @return \SkiaSharp\GRContext Returns the new  if one was created, otherwise .
     */
    public static function CreateGl() {}

    /**
     * To be added.
     * @param \SkiaSharp\GRVkBackendContext $backendContext To be added.
     * @return \SkiaSharp\GRContext To be added.
     */
    public static function CreateVulkan($backendContext) {}

    /**
     * Abandons all GPU resources and assumes the underlying backend 3D API context is not longer usable. After returning it will assume that the underlying context may no longer be valid.
     * @param bool $releaseResources Use true to indicate that the underlying 3D context is not yet lost and the  will cleanup all allocated resources before returning. Using false will ensure that the destructors of the  and any of its created resource objects will not make backend 3D API calls.
     * @return void
     */
    public function AbandonContext($releaseResources = null) {}

    /**
     * Specify the GPU resource cache limits.
     * @param int $maxResources The maximum number of resources that can be held in the cache.
     * @param int $maxResourceBytes The maximum number of bytes of video memory that can be held in the cache.
     * @return void
     */
    public function SetResourceCacheLimits($maxResources, $maxResourceBytes) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetResourceCacheLimit() {}

    /**
     * To be added.
     * @param int $maxResourceBytes To be added.
     * @return void
     */
    public function SetResourceCacheLimit($maxResourceBytes) {}

    /**
     * Informs the context that the state was modified and should resend.
     * @param \SkiaSharp\GRGlBackendState $state Flags to control what is reset.
     * @return void
     */
    public function ResetContext($state) {}

    /**
     * Call to ensure all drawing to the context has been issued to the underlying 3D API.
     * @return void
     */
    public function Flush() {}

    /**
     * To be added.
     * @param bool $synchronous To be added.
     * @return void
     */
    public function Submit($synchronous = null) {}

    /**
     * Get the maximum supported sample count for the specified color type.
     * @param \SkiaSharp\SKColorType $colorType The color type.
     * @return int Returns the maximum supported sample count.
     */
    public function GetMaxSurfaceSampleCount($colorType) {}

    /**
     * Returns the recommended sample count for a render target when using this context.
     * @param \SkiaSharp\GRPixelConfig $config The configuration of the render target.
     * @param float $dpi The display density in dots per inch.
     * @return int Returns the recommended sample count.
     */
    public function GetRecommendedSampleCount($config, $dpi) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKTraceMemoryDump $dump To be added.
     * @return void
     */
    public function DumpMemoryStatistics($dump) {}

    /**
     * To be added.
     * @return void
     */
    public function PurgeResources() {}

    /**
     * To be added.
     * @param int $milliseconds To be added.
     * @return void
     */
    public function PurgeUnusedResources($milliseconds) {}

    /**
     * To be added.
     * @param bool $scratchResourcesOnly To be added.
     * @return void
     */
    public function PurgeUnlockedResources($scratchResourcesOnly) {}

}
