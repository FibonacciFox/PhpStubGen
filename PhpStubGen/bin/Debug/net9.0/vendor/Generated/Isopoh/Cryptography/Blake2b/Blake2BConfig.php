<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Blake2b;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Blake2b.Blake2BConfig
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Configuration for the Blake2 hash.
 */
class Blake2BConfig
{
    /**
     * @var \Isopoh\Cryptography\Blake2b\LockMemoryPolicy
     * Gets or sets the policy for created memory buffers.
     */
    public $LockMemoryPolicy;

    /**
     * @var array
     * Gets or sets the personalization value used in the hash. If not null, must be 16 bytes.
     */
    public $Personalization;

    /**
     * @var array
     * Gets or sets the salt value used in the hash. If not null, must be 16 bytes.
     */
    public $Salt;

    /**
     * @var array
     * Gets or sets the key value used in the hash. If not null, must be 128 bytes or shorter.
     */
    public $Key;

    /**
     * @var int
     * Gets or sets the output size in bytes. Must be less than or equal to 64.
     */
    public $OutputSizeInBytes;

    /**
     * @var int
     * Gets or sets the output size in bits. Must be a multiple of 8.
     */
    public $OutputSizeInBits;

    /**
     * @var array
     * Gets or sets the 64-byte result buffer the Blake2 algorithm will use.
     */
    public $Result64ByteBuffer;

}
