<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.XmlDsigC14NTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the C14N XML canonicalization transform for a digital signature as defined by the World Wide Web Consortium (W3C), without comments.
 */
class XmlDsigC14NTransform extends \System\Security\Cryptography\Xml\Transform
{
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
     * Parses the specified  object as transform-specific content of a  element; this method is not supported because this element has no inner XML elements.
     * @param \System\Xml\XmlNodeList $nodeList An  object to load into the current  object.
     * @return void
     */
    public function LoadInnerXml($nodeList) {}

    /**
     * Loads the specified input into the current  object.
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
     * Returns the digest associated with an  object.
     * @param \System\Security\Cryptography\HashAlgorithm $hash The  object used to create a digest.
     * @return array The digest associated with an  object.
     */
    public function GetDigestedOutput($hash) {}

}
