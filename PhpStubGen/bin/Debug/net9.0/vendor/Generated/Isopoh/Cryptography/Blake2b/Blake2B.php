<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Blake2b;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Blake2b.Blake2B
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Convenience calls for performing Blake2 hashes.
 */
abstract class Blake2B
{
    /**
     * @method \Isopoh\Cryptography\Blake2b\Hasher Create(\Isopoh\Cryptography\Blake2b\Blake2BConfig $config, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method array ComputeHash(array $data, int $start, int $count, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method array ComputeHash(array $data, \Isopoh\Cryptography\Blake2b\Blake2BConfig $config, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     * @method array ComputeHash(array $data, int $start, int $count, \Isopoh\Cryptography\Blake2b\Blake2BConfig $config, \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall)
     */
    /**
     * Create a default Blake2 hash.
     * @param \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall The methods that get called to secure arrays. A null value defaults to ..
     * @return \Isopoh\Cryptography\Blake2b\Hasher A  that can be converted to a .
     */
    public static function Create($secureArrayCall) {}

    /**
     * Perform a default Blake2 hash on the given buffer.
     * @param array $data The buffer to hash.
     * @param \Isopoh\Cryptography\SecureArray\SecureArrayCall $secureArrayCall The methods that get called to secure arrays. A null value defaults to ..
     * @return array The hash of the buffer.
     */
    public static function ComputeHash($data, $secureArrayCall) {}

}
