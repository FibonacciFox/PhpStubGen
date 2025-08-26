<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Advanced;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Advanced.ParallelExecutionSettings
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines execution settings for methods in .
 */
class ParallelExecutionSettings extends \System\ValueType
{
    /**
     * @var \SixLabors\ImageSharp\Memory\MemoryAllocator
     * Gets the .
     */
    public $MemoryAllocator;

    /**
     * @var int
     * Gets the value used for initializing  when using TPL.
     */
    public $MaxDegreeOfParallelism;

    /**
     * @var int
     * Gets the minimum number of pixels being processed by a single task when parallelizing operations with TPL. Launching tasks for pixel regions below this limit is not worth the overhead. Initialized with  by default, the optimum value is operation specific. (The cheaper the operation, the larger the value is.)
     */
    public $MinimumPixelsProcessedPerTask;

    /**
     * Creates a new instance of having  multiplied by
     * @param int $multiplier The value to multiply  with.
     * @return \SixLabors\ImageSharp\Advanced\ParallelExecutionSettings The modified .
     */
    public function MultiplyMinimumPixelsPerTask($multiplier) {}

    /**
     * Get the default  for a
     * @param \SixLabors\ImageSharp\Configuration $configuration The .
     * @return \SixLabors\ImageSharp\Advanced\ParallelExecutionSettings The .
     */
    public static function FromConfiguration($configuration) {}

}
