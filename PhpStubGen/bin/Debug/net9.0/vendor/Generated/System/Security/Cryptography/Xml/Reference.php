<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.Reference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the  element of an XML signature.
 */
class Reference
{
    /**
     * @var string
     * Gets or sets the ID of the current .
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the  of the current .
     */
    public $Uri;

    /**
     * @var string
     * Gets or sets the type of the object being signed.
     */
    public $Type;

    /**
     * @var string
     * Gets or sets the digest method Uniform Resource Identifier (URI) of the current .
     */
    public $DigestMethod;

    /**
     * @var array
     * Gets or sets the digest value of the current .
     */
    public $DigestValue;

    /**
     * @var \System\Security\Cryptography\Xml\TransformChain
     * Gets the transform chain of the current .
     */
    public $TransformChain;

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
     * Adds a  object to the list of transforms to be performed on the data before passing it to the digest algorithm.
     * @param \System\Security\Cryptography\Xml\Transform $transform The transform to be added to the list of transforms.
     * @return void
     */
    public function AddTransform($transform) {}

}
