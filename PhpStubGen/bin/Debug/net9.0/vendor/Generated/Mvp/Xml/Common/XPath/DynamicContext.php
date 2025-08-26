<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\XPath;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XPath.DynamicContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DynamicContext extends \System\Xml\Xsl\XsltContext
{
    /**
     * @var bool
     */
    public $Whitespace;

    /**
     * @param string $baseUri
     * @param string $nextbaseUri
     * @return int
     */
    public function CompareDocument($baseUri, $nextbaseUri) {}

    /**
     * @param string $prefix
     * @return string
     */
    public function LookupNamespace($prefix) {}

    /**
     * @param string $uri
     * @return string
     */
    public function LookupPrefix($uri) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $node
     * @return bool
     */
    public function PreserveWhitespace($node) {}

    /**
     * @param string $xpath
     * @return \System\Xml\XPath\XPathExpression
     */
    public static function Compile($xpath) {}

    /**
     * @param string $name
     * @param \System\Object $value
     * @return void
     */
    public function AddVariable($name, $value) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param array $argTypes
     * @return \System\Xml\Xsl\IXsltContextFunction
     */
    public function ResolveFunction($prefix, $name, $argTypes) {}

    /**
     * @param string $prefix
     * @param string $name
     * @return \System\Xml\Xsl\IXsltContextVariable
     */
    public function ResolveVariable($prefix, $name) {}

}
