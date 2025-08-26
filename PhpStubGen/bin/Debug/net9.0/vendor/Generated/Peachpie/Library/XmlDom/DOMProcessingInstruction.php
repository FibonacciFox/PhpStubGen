<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMProcessingInstruction
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DOMProcessingInstruction extends \Peachpie\Library\XmlDom\DOMNode
{
    /**
     * @var string
     * Returns the name of the processing instruction.
     */
    public $nodeName;

    /**
     * @var string
     * Returns or sets the value of the processing instruction.
     */
    public $nodeValue;

    /**
     * @var string
     * Returns the namespace URI of the processing instruction.
     */
    public $namespaceURI;

    /**
     * @var int
     * Returns the type of the node ().
     */
    public $nodeType;

    /**
     * @var string
     * Returns the target (name) of the processing instruction.
     */
    public $target;

    /**
     * @var string
     * Returns or sets the data (value) of the processing instruction.
     */
    public $data;

    /**
     * @param string $name
     * @param string $value
     * @return void
     */
    public function __construct($name, $value = null) {}

}
