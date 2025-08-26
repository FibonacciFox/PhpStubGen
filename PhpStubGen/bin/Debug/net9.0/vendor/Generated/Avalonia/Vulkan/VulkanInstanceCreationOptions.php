<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.VulkanInstanceCreationOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class VulkanInstanceCreationOptions
{
    /**
     * @var \Avalonia\Vulkan\VkGetInstanceProcAddressDelegate
     */
    public $CustomGetProcAddressDelegate;

    /**
     * @var string
     * Sets the application name of the vulkan instance
     */
    public $ApplicationName;

    /**
     * @var \System\Version
     * Specifies the vulkan api version to use
     */
    public $VulkanVersion;

    /**
     * @var bool
     * Enables the debug layer
     */
    public $UseDebug;

}
