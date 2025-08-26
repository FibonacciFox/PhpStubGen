<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.IVulkanKhrSurfacePlatformSurfaceFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanKhrSurfacePlatformSurfaceFactory
{
    /**
     * @param \Avalonia\Vulkan\IVulkanPlatformGraphicsContext $context
     * @param \System\Object $surface
     * @return bool
     */
    public function CanRenderToSurface($context, $surface);

    /**
     * @param \Avalonia\Vulkan\IVulkanPlatformGraphicsContext $context
     * @param \System\Object $surface
     * @return \Avalonia\Vulkan\IVulkanKhrSurfacePlatformSurface
     */
    public function CreateSurface($context, $surface);

}
