<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.Pkcs12SafeBag
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the core behavior of a SafeBag value from the PKCS#12 specification and provides a base for derived classes.
 */
abstract class Pkcs12SafeBag
{
    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObjectCollection
     * Gets the modifiable collection of attributes to encode with the SafeBag value.
     */
    public $Attributes;

    /**
     * Encodes the SafeBag value and returns it as a byte array.
     * @return array A byte array representing the encoded form of the SafeBag.
     */
    public function Encode() {}

    /**
     * Gets the Object Identifier (OID) identifying the content type of this SafeBag.
     * @return \System\Security\Cryptography\Oid The Object Identifier (OID) identifying the content type of this SafeBag.
     */
    public function GetBagId() {}

}
