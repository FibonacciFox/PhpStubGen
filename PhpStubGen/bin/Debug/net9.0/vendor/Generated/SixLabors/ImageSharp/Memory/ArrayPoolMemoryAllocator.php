<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Memory;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Memory.ArrayPoolMemoryAllocator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains  and .
 */
class ArrayPoolMemoryAllocator extends \SixLabors\ImageSharp\Memory\MemoryAllocator
{
    /**
     * @var int
     * Gets the maximum size of pooled arrays in bytes.
     */
    public $MaxPoolSizeInBytes;

    /**
     * @var int
     * Gets the threshold to pool arrays in  which has less buckets for memory safety.
     */
    public $PoolSelectorThresholdInBytes;

    /**
     * @var int
     * Gets the length of the largest contiguous buffer that can be handled by this allocator instance.
     */
    public $BufferCapacityInBytes;

    /**
     * This is the default. Should be good for most use cases.
     * @return \SixLabors\ImageSharp\Memory\ArrayPoolMemoryAllocator The memory manager.
     */
    public static function CreateDefault() {}

    /**
     * For environments with very limited memory capabilities, only small buffers like image rows are pooled.
     * @return \SixLabors\ImageSharp\Memory\ArrayPoolMemoryAllocator The memory manager.
     */
    public static function CreateWithMinimalPooling() {}

    /**
     * For environments with limited memory capabilities, only small array requests are pooled, which can result in reduced throughput.
     * @return \SixLabors\ImageSharp\Memory\ArrayPoolMemoryAllocator The memory manager.
     */
    public static function CreateWithModeratePooling() {}

    /**
     * For environments where memory capabilities are not an issue, the maximum amount of array requests are pooled which results in optimal throughput.
     * @return \SixLabors\ImageSharp\Memory\ArrayPoolMemoryAllocator The memory manager.
     */
    public static function CreateWithAggressivePooling() {}

    /**
     * @return void
     */
    public function ReleaseRetainedResources() {}

    /**
     * @param int $length
     * @param \SixLabors\ImageSharp\Memory\AllocationOptions $options
     * @return \SixLabors\ImageSharp\Memory\IManagedByteBuffer
     */
    public function AllocateManagedByteBuffer($length, $options = null) {}

}
