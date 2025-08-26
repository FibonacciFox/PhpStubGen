<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMText
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Inherits from  and represents the textual content of a or .
 */
class DOMText extends \Peachpie\Library\XmlDom\DOMCharacterData
{
    /**
     * @var string
     * Returns "#text".
     */
    public $nodeName;

    /**
     * @var string
     * Returns or sets the text.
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
     * @var string
     * Gets the concatenated values of the node and all its child nodes.
     */
    public $wholeText;

    /**
     * @param string $value
     * @return void
     */
    public function __construct($value = null) {}

    /**
     * Splits the node into two nodes at the specified offset, keeping both in the tree as siblings.
     * @param int $offset The offset at which to split the node.
     * @return \Peachpie\Library\XmlDom\DOMText The new node or false if  is invalid.
     */
    public function splitText($offset) {}

    /**
     * Determines whether this text node is empty / whitespace only.
     * @return bool True or false.
     */
    public function isWhitespaceInElementContent() {}

}
