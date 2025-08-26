<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.DOMXPath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Supports XPath 1.0.
 */
class DOMXPath
{
    /**
     * @var \Peachpie\Library\XmlDom\DOMDocument
     * Returns the  associated with this object.
     */
    public $document;

    /**
     * @method void registerPhpFunctions(\Pchp\Core\PhpArray $restrict)
     * @method void registerPhpFunctions(string $restrict)
     */
    /**
     * @param \Peachpie\Library\XmlDom\DOMDocument $document
     * @return void
     */
    public function __construct($document) {}

    /**
     * Registers the given namespace with the collection of known namespaces.
     * @param string $prefix The prefix to associate with the namespace being registered.
     * @param string $uri The namespace to register.
     * @return bool True.
     */
    public function registerNamespace($prefix, $uri) {}

    /**
     * Evaluates the given XPath expression.
     * @param string $expr The expression to evaluate.
     * @param \Peachpie\Library\XmlDom\DOMNode $contextnode The context node for doing relative XPath queries. By default, the queries are relative to the root element.
     * @param bool $registerNodeNS Can be specified to disable automatic registration of the context node namespace.
     * @return \Peachpie\Library\XmlDom\DOMNodeList The  containing the result or false on error.
     */
    public function query($expr, $contextnode = null, $registerNodeNS = null) {}

    /**
     * Evaluates the given XPath expression and returns a typed result if possible.
     * @param string $expr The expression to evaluate.
     * @param \Peachpie\Library\XmlDom\DOMNode $contextnode The context node for doing relative XPath queries. By default, the queries are relative to the root element.
     * @param bool $registerNodeNS Can be specified to disable automatic registration of the context node namespace.
     * @return \Pchp\Core\PhpValue A typed result if possible or a  containing all nodes matching the given .
     */
    public function evaluate($expr, $contextnode = null, $registerNodeNS = null) {}

    /**
     * Register PHP functions as XPath functions.
     * @return void
     */
    public function registerPhpFunctions() {}

}
