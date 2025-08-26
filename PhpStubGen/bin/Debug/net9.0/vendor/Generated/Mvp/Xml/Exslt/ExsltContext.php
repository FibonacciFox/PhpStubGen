<?php
declare(strict_types=1);

namespace Mvp\Xml\Exslt;

/**
 * Stub generated from .NET type Mvp.Xml.Exslt.ExsltContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExsltContext extends \System\Xml\Xsl\XsltContext
{
    /**
     * @var \Mvp\Xml\Exslt\ExsltFunctionNamespace
     */
    public $SupportedFunctions;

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
     * @param \System\Xml\XPath\XPathNavigator $node
     * @return bool
     */
    public function PreserveWhitespace($node) {}

    /**
     * @param string $prefix
     * @param string $name
     * @return \System\Xml\Xsl\IXsltContextVariable
     */
    public function ResolveVariable($prefix, $name) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param array $argTypes
     * @return \System\Xml\Xsl\IXsltContextFunction
     */
    public function ResolveFunction($prefix, $name, $argTypes) {}

    /**
     * @param \System\Type $type
     * @return \System\Xml\XPath\XPathResultType
     */
    public static function ConvertToXPathType($type) {}

}
