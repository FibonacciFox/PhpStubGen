<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.VulkanPlatformGraphics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class VulkanPlatformGraphics implements \Avalonia\Platform\IPlatformGraphics
{
    /**
     * @var bool
     */
    public $UsesSharedContext;

    /**
     * @return \Avalonia\Platform\IPlatformGraphicsContext
     */
    public function CreateContext() {}

    /**
     * @return \Avalonia\Platform\IPlatformGraphicsContext
     */
    public function GetSharedContext() {}

    /**
     * @param \Avalonia\Vulkan\VulkanOptions $options
     * @param \Avalonia\Vulkan\VulkanPlatformSpecificOptions $platformOptions
     * @return \Avalonia\Vulkan\VulkanPlatformGraphics
     */
    public static function TryCreate($options, $platformOptions) {}

    /**
     * @return bool
     */
    public function get_UsesSharedContext() {}

}
