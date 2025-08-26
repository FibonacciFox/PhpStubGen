<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.CompositionDrawingSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class CompositionDrawingSurface extends \Avalonia\Rendering\Composition\CompositionSurface implements \System\IDisposable
{
    /**
     * Updates the surface contents using an imported memory image using a keyed mutex as the means of synchronization
     * @param \Avalonia\Rendering\Composition\ICompositionImportedGpuImage $image GPU image with new surface contents
     * @param int $acquireIndex The mutex key to wait for before accessing the image
     * @param int $releaseIndex The mutex key to release for after accessing the image
     * @return \System\Threading\Tasks\Task A task that completes when update operation is completed and user code is free to destroy or dispose the image
     */
    public function UpdateWithKeyedMutexAsync($image, $acquireIndex, $releaseIndex) {}

    /**
     * Updates the surface contents using an imported memory image using a semaphore pair as the means of synchronization
     * @param \Avalonia\Rendering\Composition\ICompositionImportedGpuImage $image GPU image with new surface contents
     * @param \Avalonia\Rendering\Composition\ICompositionImportedGpuSemaphore $waitForSemaphore The semaphore to wait for before accessing the image
     * @param \Avalonia\Rendering\Composition\ICompositionImportedGpuSemaphore $signalSemaphore The semaphore to signal after accessing the image
     * @return \System\Threading\Tasks\Task A task that completes when update operation is completed and user code is free to destroy or dispose the image
     */
    public function UpdateWithSemaphoresAsync($image, $waitForSemaphore, $signalSemaphore) {}

    /**
     * Updates the surface contents using an unspecified automatic means of synchronization provided by the underlying platform
     * @param \Avalonia\Rendering\Composition\ICompositionImportedGpuImage $image GPU image with new surface contents
     * @return \System\Threading\Tasks\Task A task that completes when update operation is completed and user code is free to destroy or dispose the image
     */
    public function UpdateAsync($image) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
