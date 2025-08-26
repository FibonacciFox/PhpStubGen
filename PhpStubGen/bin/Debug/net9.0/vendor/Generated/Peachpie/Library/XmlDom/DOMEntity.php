<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMEntity
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class represents a known entity, either parsed or unparsed, in an XML document.
 */
class DOMEntity extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @var string
     * Returns the public identifier of this entity.
     */
    public $publicId;

    /**
     * @var string
     * Returns the system identifier of this entity.
     */
    public $systemId;

    /**
     * @var string
     * Returns the name of the optional NDATA attribute.
     */
    public $notationName;

    /**
     * @var string
     * Always returns null as in PHP 5.1.6.
     */
    public $actualEncoding;

    /**
     * @var string
     * Always returns null as in PHP 5.1.6.
     */
    public $encoding;

    /**
     * @var string
     * Always returns null as in PHP 5.1.6.
     */
    public $version;

}
