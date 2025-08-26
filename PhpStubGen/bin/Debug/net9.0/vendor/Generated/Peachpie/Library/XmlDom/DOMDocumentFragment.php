<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMDocumentFragment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DOMDocumentFragment extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns "#document-fragment".
     */
    public $nodeName;

    /**
     * @var string
     * Returns null.
     */
    public $nodeValue;

    /**
     * @var string
     * Returns the namespace URI of the node.
     */
    public $namespaceURI;

    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * Appends (well-formed) XML data to this document fragment.
     * @param string $data The data to append.
     * @return bool True or false.
     */
    public function appendXML($data) {}

}
