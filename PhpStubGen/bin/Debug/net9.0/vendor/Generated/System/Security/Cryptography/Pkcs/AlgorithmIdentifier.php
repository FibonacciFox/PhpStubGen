<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.AlgorithmIdentifier
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines the algorithm used for a cryptographic operation.
 */
class AlgorithmIdentifier
{
    /**
     * @var \System\Security\Cryptography\Oid
     * The  property sets or retrieves the  object that specifies the object identifier for the algorithm.
     */
    public $Oid;

    /**
     * @var int
     * The  property sets or retrieves the key length, in bits. This property is not used for algorithms that use a fixed key length.
     */
    public $KeyLength;

    /**
     * @var array
     * The  property sets or retrieves any parameters required by the algorithm.
     */
    public $Parameters;

}
