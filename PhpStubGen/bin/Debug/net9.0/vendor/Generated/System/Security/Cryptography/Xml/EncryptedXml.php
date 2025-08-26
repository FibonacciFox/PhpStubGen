<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptedXml
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the process model for implementing XML encryption.
 */
class EncryptedXml
{
    /**
     * @var int
     * Gets or sets the XML digital signature recursion depth to prevent infinite recursion and stack overflow. This might happen if the digital signature XML contains the URI which then points back to the original XML.
     */
    public $XmlDSigSearchDepth;

    /**
     * @var \System\Security\Policy\Evidence
     * Gets or sets the evidence of the  object from which the  object is constructed.
     */
    public $DocumentEvidence;

    /**
     * @var \System\Xml\XmlResolver
     * Gets or sets the  object used by the Document Object Model (DOM) to resolve external XML references.
     */
    public $Resolver;

    /**
     * @var \System\Security\Cryptography\PaddingMode
     * Gets or sets the padding mode used for XML encryption.
     */
    public $Padding;

    /**
     * @var \System\Security\Cryptography\CipherMode
     * Gets or sets the cipher mode used for XML encryption.
     */
    public $Mode;

    /**
     * @var \System\Text\Encoding
     * Gets or sets the encoding used for XML encryption.
     */
    public $Encoding;

    /**
     * @var string
     * Gets or sets the recipient of the encrypted key information.
     */
    public $Recipient;

    /**
     * @method \System\Security\Cryptography\Xml\EncryptedData Encrypt(\System\Xml\XmlElement $inputElement, string $keyName)
     * @method array EncryptData(\System\Xml\XmlElement $inputElement, \System\Security\Cryptography\SymmetricAlgorithm $symmetricAlgorithm, bool $content)
     * @method array EncryptKey(array $keyData, \System\Security\Cryptography\RSA $rsa, bool $useOAEP)
     * @method array DecryptKey(array $keyData, \System\Security\Cryptography\RSA $rsa, bool $useOAEP)
     */
    /**
     * Determines how to resolve internal Uniform Resource Identifier (URI) references.
     * @param \System\Xml\XmlDocument $document An  object that contains an element with an ID value.
     * @param string $idValue A string that represents the ID value.
     * @return \System\Xml\XmlElement An  object that contains an ID indicating how internal Uniform Resource Identifiers (URIs) are to be resolved.
     */
    public function GetIdElement($document, $idValue) {}

    /**
     * Retrieves the decryption initialization vector (IV) from an  object.
     * @param \System\Security\Cryptography\Xml\EncryptedData $encryptedData The  object that contains the initialization vector (IV) to retrieve.
     * @param string $symmetricAlgorithmUri The Uniform Resource Identifier (URI) that describes the cryptographic algorithm associated with the  value.
     * @return array A byte array that contains the decryption initialization vector (IV).
     */
    public function GetDecryptionIV($encryptedData, $symmetricAlgorithmUri) {}

    /**
     * Retrieves the decryption key from the specified  object.
     * @param \System\Security\Cryptography\Xml\EncryptedData $encryptedData The  object that contains the decryption key to retrieve.
     * @param string $symmetricAlgorithmUri The size of the decryption key to retrieve.
     * @return \System\Security\Cryptography\SymmetricAlgorithm A  object associated with the decryption key.
     */
    public function GetDecryptionKey($encryptedData, $symmetricAlgorithmUri) {}

    /**
     * Determines the key represented by the  element.
     * @param \System\Security\Cryptography\Xml\EncryptedKey $encryptedKey The  object that contains the key to retrieve.
     * @return array A byte array that contains the key.
     */
    public function DecryptEncryptedKey($encryptedKey) {}

    /**
     * Defines a mapping between a key name and a symmetric key or an asymmetric key.
     * @param string $keyName The name to map to .
     * @param \System\Object $keyObject The symmetric key to map to .
     * @return void
     */
    public function AddKeyNameMapping($keyName, $keyObject) {}

    /**
     * Resets all key name mapping.
     * @return void
     */
    public function ClearKeyNameMappings() {}

    /**
     * Encrypts the outer XML of an element using the specified X.509 certificate.
     * @param \System\Xml\XmlElement $inputElement The XML element to encrypt.
     * @param \System\Security\Cryptography\X509Certificates\X509Certificate2 $certificate The X.509 certificate to use for encryption.
     * @return \System\Security\Cryptography\Xml\EncryptedData An  element that represents the encrypted XML data.
     */
    public function Encrypt($inputElement, $certificate) {}

    /**
     * Decrypts all  elements of the XML document that were specified during initialization of the  class.
     * @return void
     */
    public function DecryptDocument() {}

    /**
     * Encrypts data in the specified byte array using the specified symmetric algorithm.
     * @param array $plaintext The data to encrypt.
     * @param \System\Security\Cryptography\SymmetricAlgorithm $symmetricAlgorithm The symmetric algorithm to use for encryption.
     * @return array A byte array of encrypted data.
     */
    public function EncryptData($plaintext, $symmetricAlgorithm) {}

    /**
     * Decrypts an  element using the specified symmetric algorithm.
     * @param \System\Security\Cryptography\Xml\EncryptedData $encryptedData The data to decrypt.
     * @param \System\Security\Cryptography\SymmetricAlgorithm $symmetricAlgorithm The symmetric key used to decrypt .
     * @return array A byte array that contains the raw decrypted plain text.
     */
    public function DecryptData($encryptedData, $symmetricAlgorithm) {}

    /**
     * Replaces an  element with a specified decrypted sequence of bytes.
     * @param \System\Xml\XmlElement $inputElement The  element to replace.
     * @param array $decryptedData The decrypted data to replace  with.
     * @return void
     */
    public function ReplaceData($inputElement, $decryptedData) {}

    /**
     * Replaces the specified element with the specified  object.
     * @param \System\Xml\XmlElement $inputElement The element to replace with an  element.
     * @param \System\Security\Cryptography\Xml\EncryptedData $encryptedData The  object to replace the  parameter with.
     * @param bool $content to replace only the contents of the element;  to replace the entire element.
     * @return void
     */
    public static function ReplaceElement($inputElement, $encryptedData, $content) {}

    /**
     * Encrypts a key using a symmetric algorithm that a recipient uses to decrypt an  element.
     * @param array $keyData The key to encrypt.
     * @param \System\Security\Cryptography\SymmetricAlgorithm $symmetricAlgorithm The symmetric key used to encrypt .
     * @return array A byte array that represents the encrypted value of the  parameter.
     */
    public static function EncryptKey($keyData, $symmetricAlgorithm) {}

    /**
     * Decrypts an  element using a symmetric algorithm.
     * @param array $keyData An array of bytes that represents an encrypted  element.
     * @param \System\Security\Cryptography\SymmetricAlgorithm $symmetricAlgorithm The symmetric key used to decrypt .
     * @return array A byte array that contains the plain text key.
     */
    public static function DecryptKey($keyData, $symmetricAlgorithm) {}

}
