<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.XmlLicenseTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the license transform algorithm used to normalize XrML licenses for signatures.
 */
class XmlLicenseTransform extends \System\Security\Cryptography\Xml\Transform
{
    /**
     * @var array
     * Gets an array of types that are valid inputs to the  method of the current  object.
     */
    public $InputTypes;

    /**
     * @var array
     * Gets an array of types that are valid outputs from the  method of the current  object.
     */
    public $OutputTypes;

    /**
     * @var \System\Security\Cryptography\Xml\IRelDecryptor
     * Gets or sets the decryptor of the current  object.
     */
    public $Decryptor;

    /**
     * @method \System\Object GetOutput(\System\Type $type)
     */
    /**
     * Returns the output of an  object.
     * @return \System\Object The output of the  object.
     */
    public function GetOutput() {}

    /**
     * Parses the specified  object as transform-specific content of a  element; this method is not supported because the  object has no inner XML elements.
     * @param \System\Xml\XmlNodeList $nodeList An  object that encapsulates the transform to load into the current  object.
     * @return void
     */
    public function LoadInnerXml($nodeList) {}

    /**
     * Loads the specified input into the current  object.
     * @param \System\Object $obj The input to load into the current  object. The type of the input object must be .
     * @return void
     */
    public function LoadInput($obj) {}

}
