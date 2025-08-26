<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.EncryptedReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the abstract base class used in XML encryption from which the , , and  classes derive.
 */
abstract class EncryptedReference
{
    /**
     * @var string
     * Gets or sets the Uniform Resource Identifier (URI) of an  object.
     */
    public $Uri;

    /**
     * @var \System\Security\Cryptography\Xml\TransformChain
     * Gets or sets the transform chain of an  object.
     */
    public $TransformChain;

    /**
     * Adds a  object to the current transform chain of an  object.
     * @param \System\Security\Cryptography\Xml\Transform $transform A  object to add to the transform chain.
     * @return void
     */
    public function AddTransform($transform) {}

    /**
     * Returns the XML representation of an  object.
     * @return \System\Xml\XmlElement An  object that represents the values of the  element in XML encryption.
     */
    public function GetXml() {}

    /**
     * Loads an XML element into an  object.
     * @param \System\Xml\XmlElement $value An  object that represents an XML element.
     * @return void
     */
    public function LoadXml($value) {}

}
