<?php
declare(strict_types=1);

namespace Avalonia\Vulkan;

/**
 * Stub generated from .NET type Avalonia.Vulkan.IVulkanExternalSemaphore
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IVulkanExternalSemaphore extends \System\IDisposable
{
    /**
     * @property int $Handle
     */
    /**
     * @return void
     */
    public function SubmitWaitSemaphore();

    /**
     * @return void
     */
    public function SubmitSignalSemaphore();

}
