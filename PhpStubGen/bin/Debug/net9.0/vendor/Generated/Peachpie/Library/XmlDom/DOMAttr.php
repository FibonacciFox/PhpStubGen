<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMAttr
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an attribute in the  object.
 */
class DOMAttr extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns the name of the attribute.
     */
    public $nodeName;

    /**
     * @var string
     * Returns or sets the value of the attribute.
     */
    public $nodeValue;

    /**
     * @var string
     * Returns the namespace URI of the attribute.
     */
    public $namespaceURI;

    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @var string
     * Returns the name of the attribute.
     */
    public $name;

    /**
     * @var string
     * Returns or sets the value of this attribute
     */
    public $value;

    /**
     * @var bool
     * Always returns true as in PHP 5.1.6.
     */
    public $specified;

    /**
     * @var \Peachpie\Library\XmlDom\DOMElement
     * Returns the  to which this attribute belongs.
     */
    public $ownerElement;

    /**
     * @var \System\Object
     * Not implemented in PHP 5.1.6.
     */
    public $schemaTypeInfo;

    /**
     * Initializes a new  object.
     * @param string $name
     * @param string $value
     * @return void
     */
    public function __construct($name, $value = null) {}

}
