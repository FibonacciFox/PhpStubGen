<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMComment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents comment nodes, characters delimited by .
 */
class DOMComment extends \Peachpie\Library\XmlDom\DOMCharacterData
{
    /**
     * @var string
     * Returns "#comment".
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
     * @param string $value
     * @return void
     */
    public function __construct($value = null) {}

}
