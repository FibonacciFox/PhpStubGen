<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.ICompositionGpuInterop
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICompositionGpuInterop
{
    /**
     * @property bool $IsLost Indicates if the device context this instance is associated with is no longer available
     * @property array $DeviceLuid The LUID of the graphics adapter used by the compositor
     * @property array $DeviceUuid The UUID of the graphics adapter used by the compositor
     */
    /**
     * Returns the supported ways to synchronize access to the imported GPU image
     * @param string $imageHandleType
     * @return \Avalonia\Rendering\Composition\CompositionGpuImportedImageSynchronizationCapabilities
     */
    public function GetSynchronizationCapabilities($imageHandleType);

    /**
     * Asynchronously imports a texture. The returned object is immediately usable. If import operation fails, the caller is responsible for destroying the handle
     * @param \Avalonia\Rendering\Composition\ICompositionImportableSharedGpuContextImage $image An image that belongs to the same GPU context or the same GPU context sharing group as one used by compositor
     * @return \Avalonia\Rendering\Composition\ICompositionImportedGpuImage
     */
    public function ImportImage($image);

    /**
     * Asynchronously imports a semaphore object. The returned object is immediately usable. If import operation fails, the caller is responsible for destroying the handle
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return \Avalonia\Rendering\Composition\ICompositionImportedGpuSemaphore
     */
    public function ImportSemaphore($handle);

    /**
     * @method \Avalonia\Rendering\Composition\ICompositionImportedGpuImage ImportImage(\Avalonia\Platform\IPlatformHandle $handle, \Avalonia\Platform\PlatformGraphicsExternalImageProperties $properties)
     * @method \Avalonia\Rendering\Composition\ICompositionImportedGpuImage ImportSemaphore(\Avalonia\Rendering\Composition\ICompositionImportableSharedGpuContextSemaphore $image)
     */
}
