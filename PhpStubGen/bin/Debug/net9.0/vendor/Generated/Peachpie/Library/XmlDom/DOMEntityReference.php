<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMEntityReference
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * DOM entity reference.
 */
class DOMEntityReference extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns the name of the entity reference.
     */
    public $nodeName;

    /**
     * @var string
     * Returns null.
     */
    public $nodeValue;

    /**
     * @var string
     * Returns null.
     */
    public $namespaceURI;

    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @param string $name
     * @return void
     */
    public function __construct($name) {}

}
