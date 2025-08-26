<?php
declare(strict_types=1);

namespace System\Security\Cryptography\Xml;

/**
 * Stub generated from .NET type System.Security.Cryptography.Xml.Transform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the abstract base class from which all  elements that can be used in an XML digital signature derive.
 */
abstract class Transform
{
    /**
     * @var string
     * Gets or sets the Uniform Resource Identifier (URI) that identifies the algorithm performed by the current transform.
     */
    public $Algorithm;

    /**
     * @var array
     * When overridden in a derived class, gets an array of types that are valid inputs to the  method of the current  object.
     */
    public $InputTypes;

    /**
     * @var array
     * When overridden in a derived class, gets an array of types that are possible outputs from the  methods of the current  object.
     */
    public $OutputTypes;

    /**
     * @var \System\Xml\XmlElement
     * Gets or sets an  object that represents the document context under which the current  object is running.
     */
    public $Context;

    /**
     * @var \System\Collections\Hashtable
     * Gets or sets a  object that contains the namespaces that are propagated into the signature.
     */
    public $PropagatedNamespaces;

    /**
     * @method \System\Object GetOutput(\System\Type $type)
     */
    /**
     * Returns the XML representation of the current  object.
     * @return \System\Xml\XmlElement The XML representation of the current  object.
     */
    public function GetXml() {}

    /**
     * When overridden in a derived class, parses the specified  object as transform-specific content of a  element and configures the internal state of the current  object to match the  element.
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
     * When overridden in a derived class, returns the output of the current  object.
     * @return \System\Object The output of the current  object.
     */
    public function GetOutput() {}

    /**
     * When overridden in a derived class, returns the digest associated with a  object.
     * @param \System\Security\Cryptography\HashAlgorithm $hash The  object used to create a digest.
     * @return array The digest associated with a  object.
     */
    public function GetDigestedOutput($hash) {}

}
