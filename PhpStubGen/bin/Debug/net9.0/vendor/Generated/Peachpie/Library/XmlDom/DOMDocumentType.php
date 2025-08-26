<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMDocumentType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Each  has a doctype attribute whose value is either NULL or a  object.
 */
class DOMDocumentType extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @var string
     * Returns the name of this document type.
     */
    public $name;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNamedNodeMap
     * Returns a map of the entities declared by this document type.
     */
    public $entities;

    /**
     * @var \Peachpie\Library\XmlDom\DOMNamedNodeMap
     * Returns a map of the entities declared by this document type.
     */
    public $notations;

    /**
     * @var string
     * Returns the value of the public identifier of this document type.
     */
    public $publicId;

    /**
     * @var string
     * Gets the value of the system identifier on this document type.
     */
    public $systemId;

    /**
     * @var string
     * Gets the value of the DTD internal subset on this document type.
     */
    public $internalSubset;

}
