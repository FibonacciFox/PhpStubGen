<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IExternalObjectsRenderInterfaceContextFeature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IExternalObjectsRenderInterfaceContextFeature
{
    /**
     * @property array $DeviceUuid
     * @property array $DeviceLuid
     */
    /**
     * @param \Avalonia\Rendering\Composition\ICompositionImportableSharedGpuContextImage $image
     * @return \Avalonia\Platform\IPlatformRenderInterfaceImportedImage
     */
    public function ImportImage($image);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return \Avalonia\Platform\IPlatformRenderInterfaceImportedSemaphore
     */
    public function ImportSemaphore($handle);

    /**
     * @param string $imageHandleType
     * @return \Avalonia\Rendering\Composition\CompositionGpuImportedImageSynchronizationCapabilities
     */
    public function GetSynchronizationCapabilities($imageHandleType);

    /**
     * @method \Avalonia\Platform\IPlatformRenderInterfaceImportedImage ImportImage(\Avalonia\Platform\IPlatformHandle $handle, \Avalonia\Platform\PlatformGraphicsExternalImageProperties $properties)
     */
}
