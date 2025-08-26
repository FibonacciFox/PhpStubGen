<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Argon2;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Argon2.Argon2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Argon2 Hashing of passwords.
 */
class Argon2 implements \System\IDisposable
{
    /**
     * @var \Isopoh\Cryptography\Argon2\Blocks
     * Gets the  blocks.
     */
    public $Memory;

    /**
     * @var int
     * Gets the number of memory blocks, (*).
     */
    public $MemoryBlockCount;

    /**
     * @var int
     * Gets the number of memory blocks per segment. This value gets derived from the memory cost. The memory cost value is a request for that number of blocks. If that request is less than (2 * ) times the number of lanes requested, it is first bumped up to that amount. Then, it may be reduced to fit on a  times the number of lanes requested boundary.
     */
    public $SegmentBlockCount;

    /**
     * @var int
     * Gets the number of memory blocks per lane.  * .
     */
    public $LaneBlockCount;

    /**
     * @method string Hash(array $password, array $secret, int $timeCost, int $memoryCost, int $parallelism, \Isopoh\Cryptography\Argon2\Argon2Type $type, int $hashLength, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method string Hash(string $password, string $secret, int $timeCost, int $memoryCost, int $parallelism, \Isopoh\Cryptography\Argon2\Argon2Type $type, int $hashLength, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method string Hash(string $password, int $timeCost, int $memoryCost, int $parallelism, \Isopoh\Cryptography\Argon2\Argon2Type $type, int $hashLength, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, array $password, array $secret, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, array $password, array $secret, int $threads, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, array $password, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, array $password, int $threads, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, string $password, string $secret, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, string $password, string $secret, int $threads, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, string $password, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method bool Verify(string $encoded, string $password, int $threads, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     */
    /**
     * Zero sensitive memories and dispose of resources.
     * @return void
     */
    public function Dispose() {}

    /**
     * Hash the given password to a Argon2 hash string.
     * @param \Isopoh\Cryptography\Argon2\Argon2Config $configToHash Contains all the information used to create the hash returned.
     * @return string The Argon2 hash of the given password.
     */
    public static function Hash($configToHash) {}

    /**
     * Verify the given Argon2 hash as being that of the given password.
     * @param string $encoded The Argon2 hash string. This has the actual hash along with other parameters used in the hash.
     * @param \Isopoh\Cryptography\Argon2\Argon2Config $configToVerify The configuration that contains the values used to created .
     * @return bool True on success; false otherwise.
     */
    public static function Verify($encoded, $configToVerify) {}

}
