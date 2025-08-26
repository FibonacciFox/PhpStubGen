<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.Signature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  element of an XML signature.
 */
class Signature
{
    /**
     * @var string
     * Gets or sets the ID of the current .
     */
    public $Id;

    /**
     * @var \System\Security\Cryptography\Xml\SignedInfo
     * Gets or sets the  of the current .
     */
    public $SignedInfo;

    /**
     * @var array
     * Gets or sets the value of the digital signature.
     */
    public $SignatureValue;

    /**
     * @var \System\Security\Cryptography\Xml\KeyInfo
     * Gets or sets the  of the current .
     */
    public $KeyInfo;

    /**
     * @var \System\Collections\IList
     * Gets or sets a list of objects to be signed.
     */
    public $ObjectList;

    /**
     * Returns the XML representation of the .
     * @return \System\Xml\XmlElement The XML representation of the .
     */
    public function GetXml() {}

    /**
     * Loads a  state from an XML element.
     * @param \System\Xml\XmlElement $value The XML element from which to load the  state.
     * @return void
     */
    public function LoadXml($value) {}

    /**
     * Adds a  to the list of objects to be signed.
     * @param \System\Security\Cryptography\Xml\DataObject $dataObject The  to be added to the list of objects to be signed.
     * @return void
     */
    public function AddObject($dataObject) {}

}
