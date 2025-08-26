<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.SignedInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains information about the canonicalization algorithm and signature algorithm used for the XML signature.
 */
class SignedInfo implements \System\Collections\ICollection
{
    /**
     * @var int
     * Gets the number of references in the current  object.
     */
    public $Count;

    /**
     * @var bool
     * Gets a value that indicates whether the collection is read-only.
     */
    public $IsReadOnly;

    /**
     * @var bool
     * Gets a value that indicates whether the collection is synchronized.
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     * Gets an object to use for synchronization.
     */
    public $SyncRoot;

    /**
     * @var string
     * Gets or sets the ID of the current  object.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the canonicalization algorithm that is used before signing for the current  object.
     */
    public $CanonicalizationMethod;

    /**
     * @var \System\Security\Cryptography\Xml\Transform
     * Gets a  object used for canonicalization.
     */
    public $CanonicalizationMethodObject;

    /**
     * @var string
     * Gets or sets the name of the algorithm used for signature generation and validation for the current  object.
     */
    public $SignatureMethod;

    /**
     * @var string
     * Gets or sets the length of the signature for the current  object.
     */
    public $SignatureLength;

    /**
     * @var \System\Collections\ArrayList
     * Gets a list of the  objects of the current  object.
     */
    public $References;

    /**
     * Returns an enumerator that iterates through the collection of references.
     * @return \System\Collections\IEnumerator An enumerator that iterates through the collection of references.
     */
    public function GetEnumerator() {}

    /**
     * Copies the elements of this instance into an  object, starting at a specified index in the array.
     * @param \System\Array $array An  object that holds the collection's elements.
     * @param int $index The beginning index in the array where the elements are copied.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Returns the XML representation of the  object.
     * @return \System\Xml\XmlElement The XML representation of the  instance.
     */
    public function GetXml() {}

    /**
     * Loads a  state from an XML element.
     * @param \System\Xml\XmlElement $value The XML element from which to load the  state.
     * @return void
     */
    public function LoadXml($value) {}

    /**
     * Adds a  object to the list of references to digest and sign.
     * @param \System\Security\Cryptography\Xml\Reference $reference The reference to add to the list of references.
     * @return void
     */
    public function AddReference($reference) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
