<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.XmlDecryptionTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the order of XML Digital Signature and XML Encryption operations when both are performed on the same document.
 */
class XmlDecryptionTransform extends \System\Security\Cryptography\Xml\Transform
{
    /**
     * @var \System\Security\Cryptography\Xml\EncryptedXml
     * Gets or sets an  object that contains information about the keys necessary to decrypt an XML document.
     */
    public $EncryptedXml;

    /**
     * @var array
     * Gets an array of types that are valid inputs to the  method of the current  object.
     */
    public $InputTypes;

    /**
     * @var array
     * Gets an array of types that are possible outputs from the  methods of the current  object.
     */
    public $OutputTypes;

    /**
     * @method \System\Object GetOutput(\System\Type $type)
     */
    /**
     * Adds a Uniform Resource Identifier (URI) to exclude from processing.
     * @param string $uri A Uniform Resource Identifier (URI) to exclude from processing
     * @return void
     */
    public function AddExceptUri($uri) {}

    /**
     * Parses the specified  object as transform-specific content of a  element and configures the internal state of the current  object to match the  element.
     * @param \System\Xml\XmlNodeList $nodeList An  object that specifies transform-specific content for the current  object.
     * @return void
     */
    public function LoadInnerXml($nodeList) {}

    /**
     * When overridden in a derived class, loads the specified input into the current  object.
     * @param \System\Object $obj The input to load into the current  object.
     * @return void
     */
    public function LoadInput($obj) {}

    /**
     * Returns the output of the current  object.
     * @return \System\Object The output of the current  object.
     */
    public function GetOutput() {}

}
