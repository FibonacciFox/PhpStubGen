<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformRenderInterfaceImportedImage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPlatformRenderInterfaceImportedImage extends \Avalonia\Platform\IPlatformRenderInterfaceImportedObject
{
    /**
     * @param int $acquireIndex
     * @param int $releaseIndex
     * @return \Avalonia\Platform\IBitmapImpl
     */
    public function SnapshotWithKeyedMutex($acquireIndex, $releaseIndex);

    /**
     * @param \Avalonia\Platform\IPlatformRenderInterfaceImportedSemaphore $waitForSemaphore
     * @param \Avalonia\Platform\IPlatformRenderInterfaceImportedSemaphore $signalSemaphore
     * @return \Avalonia\Platform\IBitmapImpl
     */
    public function SnapshotWithSemaphores($waitForSemaphore, $signalSemaphore);

    /**
     * @return \Avalonia\Platform\IBitmapImpl
     */
    public function SnapshotWithAutomaticSync();

}
