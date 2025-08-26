<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpHash.HashPhpResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The Hashing Context PHP Resource.
 */
abstract class HashPhpResource
{
    /**
     * @var int
     * HMAC key max size.
     */
    public $BlockSize;

    /**
     * hash_copy
     * @return \Pchp\Library\PhpHash\HashPhpResource
     */
    public function Clone() {}

    /**
     * hash_init Restart the hashing algorithm.
     * @return void
     */
    public function Init() {}

    /**
     * hash_update Push more data into the algorithm, incremental hashing.
     * @param array $data
     * @return bool
     */
    public function Update($data) {}

    /**
     * hash_final Finalize the algorithm. Get the result.
     * @return array
     */
    public function Final() {}

    /**
     * Simply compute hash on existing HashPhpResource instance. No HMAC. The algorithm is reinitialized.
     * @param array $data
     * @return array
     */
    public function ComputeHash($data) {}

}
