<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Blake2b;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Blake2b.Blake2BCore
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The core of the Blake2 hash
 */
class Blake2BCore implements \System\IDisposable
{
    /**
     * @method array HashFinal(array $hash)
     * @method array HashFinal(array $hash, bool $isEndOfLayer)
     * @method array HashFinal(bool $isEndOfLayer)
     */
    /**
     * Release unmanaged resources.
     * @return void
     */
    public function Dispose() {}

    /**
     * Initialize the hash
     * @param array $config
     * @return void
     */
    public function Initialize($config) {}

    /**
     * Update the hash state
     * @param array $array Data to use to update the hash state.
     * @param int $start Index of the first byte in  to use.
     * @param int $count Number of bytes in  to use.
     * @return void
     */
    public function HashCore($array, $start, $count) {}

    /**
     * Return the hash
     * @return array The 64-byte hash.
     */
    public function HashFinal() {}

}
