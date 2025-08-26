<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMNotation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * DOM notation.
 */
class DOMNotation extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns the value of the public identifier on the notation declaration.
     */
    public $publicId;

    /**
     * @var string
     * Returns the value of the system identifier on the notation declaration.
     */
    public $systemId;

    /**
     * @var string
     * Returns the name of the notation node.
     */
    public $nodeName;

    /**
     * @var string
     * Returns or sets the value of the notation node.
     */
    public $nodeValue;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNamedNodeMap
     * Returns the attributes of this notation node.
     */
    public $attributes;

}
