<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Argon2;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Argon2.Argon2Config
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds configuration needed to perform an Argon2 hash.
 */
class Argon2Config
{
    /**
     * @var \Isopoh\Cryptography\Argon2\Argon2Version
     * Gets or sets the Argon2 version used in the password hash. Defaults to . (0x13).
     */
    public $Version;

    /**
     * @var \Isopoh\Cryptography\Argon2\Argon2Type
     * Gets or sets the Argon2 type. Default to hybrid.
     */
    public $Type;

    /**
     * @var int
     * Gets or sets the hash length to output. Minimum of 4. Default 32.
     */
    public $HashLength;

    /**
     * @var array
     * Gets or sets the password to hash.
     */
    public $Password;

    /**
     * @var array
     * Gets or sets the salt used in the password hash. If non-null, must be at least 8 bytes.
     */
    public $Salt;

    /**
     * @var array
     * Gets or sets the secret used in the password hash.
     */
    public $Secret;

    /**
     * @var array
     * Gets or sets the associated data used in the password hash.
     */
    public $AssociatedData;

    /**
     * @var int
     * Gets or sets the time cost used in the password hash. Minimum of 1. Defaults to 3.
     */
    public $TimeCost;

    /**
     * @var int
     * Gets or sets the memory cost used in the password hash. Minimum of 1. Defaults to 65536.
     */
    public $MemoryCost;

    /**
     * @var int
     * Gets or sets the lanes used in the password hash. Minimum of 1. Defaults to 4.
     */
    public $Lanes;

    /**
     * @var int
     * Gets or sets the threads used in the password hash. Minimum of 1. Defaults to 1.
     */
    public $Threads;

    /**
     * @var bool
     * Gets or sets a value indicating whether to clear the password as soon as it is no longer needed.
     */
    public $ClearPassword;

    /**
     * @var bool
     * Gets or sets a value indicating whether to clear the secret as soon as it is no longer needed.
     */
    public $ClearSecret;

    /**
     * @var \Isopoh\Cryptography\SecureArray\SecureArrayCall
     * Gets or sets the methods that get called to secure arrays. Defaults to ..
     */
    public $SecureArrayCall;

}
