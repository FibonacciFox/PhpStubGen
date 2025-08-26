<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.IVulkanContextExternalObjectsFeature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanContextExternalObjectsFeature
{
    /**
     * @property array $DeviceUuid
     * @property array $DeviceLuid
     */
    /**
     * @param string $imageHandleType
     * @return \Avalonia\Rendering\Composition\CompositionGpuImportedImageSynchronizationCapabilities
     */
    public function GetSynchronizationCapabilities($imageHandleType);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @param \Avalonia\Platform\PlatformGraphicsExternalImageProperties $properties
     * @return \Avalonia\Vulkan\IVulkanExternalImage
     */
    public function ImportImage($handle, $properties);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return \Avalonia\Vulkan\IVulkanExternalSemaphore
     */
    public function ImportSemaphore($handle);

}
