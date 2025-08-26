<?php
declare(strict_types=1);

namespace System\Xml\Xsl;

/**
 * Stub generated from .NET type System.Xml.Xsl.XsltContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XsltContext extends \System\Xml\XmlNamespaceManager
{
    /**
     * @var bool
     */
    public $Whitespace;

    /**
     * @param string $prefix
     * @param string $name
     * @return \System\Xml\Xsl\IXsltContextVariable
     */
    public function ResolveVariable($prefix, $name) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param array $ArgTypes
     * @return \System\Xml\Xsl\IXsltContextFunction
     */
    public function ResolveFunction($prefix, $name, $ArgTypes) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $node
     * @return bool
     */
    public function PreserveWhitespace($node) {}

    /**
     * @param string $baseUri
     * @param string $nextbaseUri
     * @return int
     */
    public function CompareDocument($baseUri, $nextbaseUri) {}

}
