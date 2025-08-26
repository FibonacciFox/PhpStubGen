<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.DataObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the object element of an XML signature that holds data to be signed.
 */
class DataObject
{
    /**
     * @var string
     * Gets or sets the identification of the current  object.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the MIME type of the current  object.
     */
    public $MimeType;

    /**
     * @var string
     * Gets or sets the encoding of the current  object.
     */
    public $Encoding;

    /**
     * @var \System\Xml\XmlNodeList
     * Gets or sets the data value of the current  object.
     */
    public $Data;

    /**
     * Returns the XML representation of the  object.
     * @return \System\Xml\XmlElement The XML representation of the  object.
     */
    public function GetXml() {}

    /**
     * Loads a  state from an XML element.
     * @param \System\Xml\XmlElement $value The XML element to load the  state from.
     * @return void
     */
    public function LoadXml($value) {}

}
