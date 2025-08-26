<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.IVulkanInstance
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanInstance
{
    /**
     * @property \System\IntPtr $Handle
     */
    /**
     * @param \System\IntPtr $instance
     * @param string $name
     * @return \System\IntPtr
     */
    public function GetInstanceProcAddress($instance, $name);

    /**
     * @param \System\IntPtr $device
     * @param string $name
     * @return \System\IntPtr
     */
    public function GetDeviceProcAddress($device, $name);

}
