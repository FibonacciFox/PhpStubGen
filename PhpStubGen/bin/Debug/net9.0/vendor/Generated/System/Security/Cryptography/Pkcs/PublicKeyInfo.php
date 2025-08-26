<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.PublicKeyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class represents information associated with a public key.
 */
class PublicKeyInfo
{
    /**
     * @var \System\Security\Cryptography\Pkcs\AlgorithmIdentifier
     * The  property retrieves the algorithm identifier associated with the public key.
     */
    public $Algorithm;

    /**
     * @var array
     * The  property retrieves the value of the encoded public component of the public key pair.
     */
    public $KeyValue;

}
