<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.VkGetInstanceProcAddressDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class VkGetInstanceProcAddressDelegate extends \System\MulticastDelegate
{
    /**
     * @param \System\IntPtr $instance
     * @param string $name
     * @return \System\IntPtr
     */
    public function Invoke($instance, $name) {}

    /**
     * @param \System\IntPtr $instance
     * @param string $name
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($instance, $name, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \System\IntPtr
     */
    public function EndInvoke($result) {}

}
