<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.VulkanPlatformGraphics.IVulkanDeviceFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanDeviceFactory
{
    /**
     * @property bool $UsesShadedDevice
     */
    /**
     * @param \Avalonia\Vulkan\VulkanPlatformSpecificOptions $platformOptions
     * @return \Avalonia\Vulkan\IVulkanDevice
     */
    public function GetSharedDevice($platformOptions);

    /**
     * @param \Avalonia\Vulkan\VulkanPlatformSpecificOptions $platformOptions
     * @return \Avalonia\Vulkan\IVulkanDevice
     */
    public function CreateDevice($platformOptions);

}
