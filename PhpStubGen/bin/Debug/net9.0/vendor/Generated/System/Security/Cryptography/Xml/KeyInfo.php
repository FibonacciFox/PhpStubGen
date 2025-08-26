<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.KeyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an XML digital signature or XML encryption  element.
 */
class KeyInfo implements \System\Collections\IEnumerable
{
    /**
     * @var string
     * Gets or sets the key information identity.
     */
    public $Id;

    /**
     * @var int
     * Gets the number of  objects contained in the  object.
     */
    public $Count;

    /**
     * @method \System\Collections\IEnumerator GetEnumerator(\System\Type $requestedObjectType)
     */
    /**
     * Returns the XML representation of the  object.
     * @return \System\Xml\XmlElement The XML representation of the  object.
     */
    public function GetXml() {}

    /**
     * Loads a  state from an XML element.
     * @param \System\Xml\XmlElement $value The XML element from which to load the  state.
     * @return void
     */
    public function LoadXml($value) {}

    /**
     * Adds a  that represents a particular type of  information to the  object.
     * @param \System\Security\Cryptography\Xml\KeyInfoClause $clause The  to add to the  object.
     * @return void
     */
    public function AddClause($clause) {}

    /**
     * Returns an enumerator of the  objects in the  object.
     * @return \System\Collections\IEnumerator An enumerator of the subelements of  that can be used to iterate through the collection.
     */
    public function GetEnumerator() {}

}
