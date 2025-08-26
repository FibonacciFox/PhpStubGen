<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Memory;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Memory.MemoryAllocator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Memory managers are used to allocate memory for image processing operations.
 */
abstract class MemoryAllocator
{
    /**
     * Allocates an .
     * @param int $length The requested buffer length.
     * @param \SixLabors\ImageSharp\Memory\AllocationOptions $options The allocation options.
     * @return \SixLabors\ImageSharp\Memory\IManagedByteBuffer The .
     */
    public function AllocateManagedByteBuffer($length, $options = null) {}

    /**
     * Releases all retained resources not being in use. Eg: by resetting array pools and letting GC to free the arrays.
     * @return void
     */
    public function ReleaseRetainedResources() {}

}
