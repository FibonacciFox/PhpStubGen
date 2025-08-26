<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Memory;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Memory.SimpleGcMemoryAllocator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements  by newing up managed arrays on every allocation request.
 */
class SimpleGcMemoryAllocator extends \SixLabors\ImageSharp\Memory\MemoryAllocator
{
    /**
     * @param int $length
     * @param \SixLabors\ImageSharp\Memory\AllocationOptions $options
     * @return \SixLabors\ImageSharp\Memory\IManagedByteBuffer
     */
    public function AllocateManagedByteBuffer($length, $options = null) {}

}
