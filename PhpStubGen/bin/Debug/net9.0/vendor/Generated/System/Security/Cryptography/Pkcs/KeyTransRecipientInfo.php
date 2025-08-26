<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.KeyTransRecipientInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines key transport recipient information.        Key transport algorithms typically use the RSA algorithm, in which  an originator establishes a shared cryptographic key with a recipient by generating that key and  then transporting it to the recipient. This is in contrast to key agreement algorithms, in which the two parties that will be using a cryptographic key both take part in its generation, thereby mutually agreeing to that key.
 */
class KeyTransRecipientInfo extends \System\Security\Cryptography\Pkcs\RecipientInfo
{
    /**
     * @var int
     * The  property retrieves the version of the key transport recipient. The version of the key transport recipient is automatically set for  objects in this class, and the value  implies that the recipient is taking part in a key transport algorithm.
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifier
     * The  property retrieves the subject identifier associated with the encrypted content.
     */
    public $RecipientIdentifier;

    /**
     * @var \System\Security\Cryptography\Pkcs\AlgorithmIdentifier
     * The  property retrieves the key encryption algorithm used to encrypt the content encryption key.
     */
    public $KeyEncryptionAlgorithm;

    /**
     * @var array
     * The  property retrieves the encrypted key for this key transport recipient.
     */
    public $EncryptedKey;

}
