<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Blake2b;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Blake2b.Blake2BTreeConfig
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Parameters for the tree hash
 */
class Blake2BTreeConfig
{
    /**
     * @var int
     * Gets or sets the intermediate hash size
     */
    public $IntermediateHashSize;

    /**
     * @var int
     * Gets or sets the tree maximum height.
     */
    public $MaxHeight;

    /**
     * @var int
     * Get or sets the tree leaf size.
     */
    public $LeafSize;

    /**
     * @var int
     * Gets or sets the tree fan out value.
     */
    public $FanOut;

    /**
     * Create an instance of the  for parallel hash computation.
     * @param int $parallelism The amount of parallelism to invoke when generating the hash.
     * @return \Isopoh\Cryptography\Blake2b\Blake2BTreeConfig An instance of the  suitable for generating a hash.
     */
    public static function CreateInterleaved($parallelism) {}

}
