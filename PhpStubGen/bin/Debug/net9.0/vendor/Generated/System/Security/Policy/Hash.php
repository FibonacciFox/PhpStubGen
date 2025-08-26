<?php
declare(strict_types=1);

namespace System\Security\Policy;

/**
 * Stub generated from .NET type System.Security.Policy.Hash
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides evidence about the hash value for an assembly. This class cannot be inherited.
 */
class Hash extends \System\Security\Policy\EvidenceBase implements \System\Runtime\Serialization\ISerializable
{
    /**
     * @var array
     * Gets the  hash value for the assembly.
     */
    public $MD5;

    /**
     * @var array
     * Gets the  hash value for the assembly.
     */
    public $SHA1;

    /**
     * @var array
     * Gets the  hash value for the assembly.
     */
    public $SHA256;

    /**
     * Creates a  object that contains an  hash value.
     * @param array $md5 A byte array that contains an  hash value.
     * @return \System\Security\Policy\Hash An object that contains the hash value provided by the  parameter.
     */
    public static function CreateMD5($md5) {}

    /**
     * Creates a  object that contains a  hash value.
     * @param array $sha1 A byte array that contains a  hash value.
     * @return \System\Security\Policy\Hash An object that contains the hash value provided by the  parameter.
     */
    public static function CreateSHA1($sha1) {}

    /**
     * Creates a  object that contains a  hash value.
     * @param array $sha256 A byte array that contains a  hash value.
     * @return \System\Security\Policy\Hash A hash object that contains the hash value provided by the  parameter.
     */
    public static function CreateSHA256($sha256) {}

    /**
     * Computes the hash value for the assembly using the specified hash algorithm.
     * @param \System\Security\Cryptography\HashAlgorithm $hashAlg The hash algorithm to use to compute the hash value for the assembly.
     * @return array A byte array that represents the hash value for the assembly.
     */
    public function GenerateHash($hashAlg) {}

    /**
     * Gets the  object with the parameter name and additional exception information.
     * @param \System\Runtime\Serialization\SerializationInfo $info The object that holds the serialized object data.
     * @param \System\Runtime\Serialization\StreamingContext $context The contextual information about the source or destination.
     * @return void
     */
    public function GetObjectData($info, $context) {}

    /**
     * Returns a string representation of the current .
     * @return string A representation of the current .
     */
    public function ToString() {}

}
