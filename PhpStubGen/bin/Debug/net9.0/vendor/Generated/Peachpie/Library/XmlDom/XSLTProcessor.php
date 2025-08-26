<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.XSLTProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements the XSLT processor.
 */
class XSLTProcessor
{
    /**
     * @method bool importStylesheet(\Peachpie\Library\XmlDom\SimpleXMLElement $stylesheet)
     * @method bool setParameter(string $ns, string $name, string $value)
     * @method void registerPHPFunctions(string $restrict)
     * @method void registerPHPFunctions(\Pchp\Core\PhpArray $restrict)
     */
    /**
     * Import a stylesheet.
     * @param \Peachpie\Library\XmlDom\DOMDocument $doc The imported style sheet passed as a  object.
     * @return bool True or false.
     */
    public function importStylesheet($doc) {}

    /**
     * Transforms the source node to a  applying the stylesheet given by the method.
     * @param \Peachpie\Library\XmlDom\DOMNode $node The node to be transformed.
     * @return \Peachpie\Library\XmlDom\DOMDocument The resulting  or false on error.
     */
    public function transformToDoc($node) {}

    /**
     * Transforms the source node to an URI applying the stylesheet given by the method.
     * @param \Pchp\Core\Context $ctx The current runtime context.
     * @param \Peachpie\Library\XmlDom\DOMDocument $doc The document to transform.
     * @param string $uri The destination URI.
     * @return \Pchp\Core\PhpValue Returns the number of bytes written or false if an error occurred.
     */
    public function transformToUri($ctx, $doc, $uri) {}

    /**
     * Transforms the source node to a string applying the stylesheet given by the method.
     * @param \Peachpie\Library\XmlDom\DOMDocument $doc The document to transform.
     * @return \Pchp\Core\PhpString The result of the transformation as a string or FALSE on error.
     */
    public function transformToXml($doc) {}

    /**
     * Sets value for a parameter.
     * @param string $ns The namespace URI of the XSLT parameter.
     * @param \Pchp\Core\PhpArray $name The local name of the XSLT parameter or an array of name => option pairs.
     * @param string $value The new value of the XSLT parameter.
     * @return bool True or false.
     */
    public function setParameter($ns, $name, $value = null) {}

    /**
     * Gets value of a parameter.
     * @param string $ns The namespace URI of the XSLT parameter.
     * @param string $name The local name of the XSLT parameter.
     * @return string The value of the parameter (as a string), or FALSE if it's not set.
     */
    public function getParameter($ns, $name) {}

    /**
     * Removes a parameter.
     * @param string $ns The namespace URI of the XSLT parameter.
     * @param string $name The local name of the XSLT parameter.
     * @return bool True or false.
     */
    public function removeParameter($ns, $name) {}

    /**
     * Determine if this extension has EXSLT support.
     * @return bool False.
     */
    public function hasExsltSupport() {}

    /**
     * Enables the ability to use PHP functions as XSLT functions.
     * @return void
     */
    public function registerPHPFunctions() {}

}
