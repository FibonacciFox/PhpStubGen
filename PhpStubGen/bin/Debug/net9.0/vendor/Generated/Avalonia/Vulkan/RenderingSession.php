<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.VulkanKhrRenderTarget.RenderingSession
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RenderingSession implements \Avalonia\Vulkan\IVulkanRenderSession
{
    /**
     * @var \Avalonia\Vulkan\Interop\VulkanDisplay
     */
    public $Display;

    /**
     * @var \Avalonia\PixelSize
     */
    public $Size;

    /**
     * @var float
     */
    public $Scaling;

    /**
     * @var bool
     */
    public $IsYFlipped;

    /**
     * @var \Avalonia\Vulkan\VulkanImageInfo
     */
    public $ImageInfo;

    /**
     * @var bool
     */
    public $IsRgba;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return float
     */
    public function get_Scaling() {}

    /**
     * @return \Avalonia\PixelSize
     */
    public function get_Size() {}

    /**
     * @return bool
     */
    public function get_IsYFlipped() {}

    /**
     * @return \Avalonia\Vulkan\VulkanImageInfo
     */
    public function get_ImageInfo() {}

    /**
     * @return bool
     */
    public function get_IsRgba() {}

}
