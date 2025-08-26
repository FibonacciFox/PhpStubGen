<?php
declare(strict_types=1);

namespace Isopoh\Cryptography\Blake2b;

/**
 * Stub generated from .NET type Isopoh.Cryptography.Blake2b.Hasher
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The bash hasher class.
 */
abstract class Hasher implements \System\IDisposable
{
    /**
     * @method void Update(array $data, int $start, int $count)
     */
    /**
     * Initialize for hash generation.
     * @return void
     */
    public function Init() {}

    /**
     * Generate the hash from the hash's state.
     * @return array The generated hash.
     */
    public function Finish() {}

    /**
     * Update the hash's state with the given data.
     * @param array $data The data to add to the hash's state
     * @return void
     */
    public function Update($data) {}

    /**
     * Create a  from this.
     * @return \System\Security\Cryptography\HashAlgorithm The  based on this .
     */
    public function AsHashAlgorithm() {}

    /**
     * Zero and release sensitive resources.
     * @return void
     */
    public function Dispose() {}

}
