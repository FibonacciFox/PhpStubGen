<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.IVulkanKhrSurfacePlatformSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanKhrSurfacePlatformSurface extends \System\IDisposable
{
    /**
     * @property float $Scaling
     * @property \Avalonia\PixelSize $Size
     */
    /**
     * @param \Avalonia\Vulkan\IVulkanPlatformGraphicsContext $context
     * @return int
     */
    public function CreateSurface($context);

}
