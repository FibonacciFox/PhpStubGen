<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.RecipientInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class represents information about a CMS/PKCS #7 message recipient. The  class is an abstract class inherited by the  and  classes.
 */
abstract class RecipientInfo
{
    /**
     * @var \System\Security\Cryptography\Pkcs\RecipientInfoType
     * The  property retrieves the type of the recipient. The type of the recipient determines which of two major protocols is used to establish a key between the originator and the recipient of a CMS/PKCS #7 message.
     */
    public $Type;

    /**
     * @var int
     * The  abstract property retrieves the version of the recipient information. Derived classes automatically set this property for their objects, and the value indicates whether it is using PKCS #7 or Cryptographic Message Syntax (CMS) to protect messages. The version also implies whether the  object establishes a cryptographic key by a key agreement algorithm or a key transport algorithm.
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifier
     * The  abstract property retrieves the identifier of the recipient.
     */
    public $RecipientIdentifier;

    /**
     * @var \System\Security\Cryptography\Pkcs\AlgorithmIdentifier
     * The  abstract property retrieves the algorithm used to perform the key establishment.
     */
    public $KeyEncryptionAlgorithm;

    /**
     * @var array
     * The  abstract property retrieves the encrypted recipient keying material.
     */
    public $EncryptedKey;

}
