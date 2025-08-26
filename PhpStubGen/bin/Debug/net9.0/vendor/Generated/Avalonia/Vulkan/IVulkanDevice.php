<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.IVulkanDevice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanDevice extends \System\IDisposable, \Avalonia\Platform\IOptionalFeatureProvider
{
    /**
     * @property \System\IntPtr $Handle
     * @property \System\IntPtr $PhysicalDeviceHandle
     * @property \System\IntPtr $MainQueueHandle
     * @property int $GraphicsQueueFamilyIndex
     * @property \Avalonia\Vulkan\IVulkanInstance $Instance
     * @property bool $IsLost
     */
    /**
     * @return \System\IDisposable
     */
    public function Lock();

}
