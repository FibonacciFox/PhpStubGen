<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.XmlDsigExcC14NTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the exclusive C14N XML canonicalization transform for a digital signature as defined by the World Wide Web Consortium (W3C), without comments.
 */
class XmlDsigExcC14NTransform extends \System\Security\Cryptography\Xml\Transform
{
    /**
     * @var string
     * Gets or sets a string that contains namespace prefixes to canonicalize using the standard canonicalization algorithm.
     */
    public $InclusiveNamespacesPrefixList;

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

    /**
     * Returns the digest associated with a  object.
     * @param \System\Security\Cryptography\HashAlgorithm $hash The  object used to create a digest.
     * @return array The digest associated with a  object.
     */
    public function GetDigestedOutput($hash) {}

}
