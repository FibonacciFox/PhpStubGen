<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Pkcs;

/**
 * Stub generated from .NET type System.Security.Cryptography.Pkcs.KeyAgreeRecipientInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The  class defines key agreement recipient information. Key agreement algorithms typically use the Diffie-Hellman key agreement algorithm, in which the two parties that establish a shared cryptographic key both take part in its generation and, by definition, agree on that key. This is in contrast to key transport algorithms, in which one party generates the key unilaterally and sends, or transports it, to the other party.
 */
class KeyAgreeRecipientInfo extends \System\Security\Cryptography\Pkcs\RecipientInfo
{
    /**
     * @var int
     * The  property retrieves the version of the key agreement recipient. This is automatically set for  objects in this class, and the value  implies that the recipient is taking part in a key agreement algorithm.
     */
    public $Version;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifier
     * The  property retrieves the identifier of the recipient.
     */
    public $RecipientIdentifier;

    /**
     * @var \System\Security\Cryptography\Pkcs\AlgorithmIdentifier
     * The  property retrieves the algorithm used to perform the key agreement.
     */
    public $KeyEncryptionAlgorithm;

    /**
     * @var array
     * The  property retrieves the encrypted recipient keying material.
     */
    public $EncryptedKey;

    /**
     * @var \System\Security\Cryptography\Pkcs\SubjectIdentifierOrKey
     * The  property retrieves information about the originator of the key agreement for key agreement algorithms that warrant it.
     */
    public $OriginatorIdentifierOrKey;

    /**
     * @var \System\DateTime
     * The  property retrieves the date and time of the start of the key agreement protocol by the originator.
     */
    public $Date;

    /**
     * @var \System\Security\Cryptography\CryptographicAttributeObject
     * The  property retrieves attributes of the keying material.
     */
    public $OtherKeyAttribute;

}
