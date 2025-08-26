<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.XmlDsigEnvelopedSignatureTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the enveloped signature transform for an XML digital signature as defined by the W3C.
 */
class XmlDsigEnvelopedSignatureTransform extends \System\Security\Cryptography\Xml\Transform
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
     * Parses the specified  as transform-specific content of a  element and configures the internal state of the current  object to match the  element.
     * @param \System\Xml\XmlNodeList $nodeList An  to load into the current  object.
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

}
