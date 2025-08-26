<?php
declare(strict_types=1);

namespace Mvp\Xml\Exslt;

/**
 * Stub generated from .NET type Mvp.Xml.Exslt.ExsltTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ExsltTransform
{
    /**
     * @var \Mvp\Xml\Exslt\ExsltFunctionNamespace
     */
    public $SupportedFunctions;

    /**
     * @var bool
     */
    public $MultiOutput;

    /**
     * @var \System\Xml\XmlWriterSettings
     */
    public $OutputSettings;

    /**
     * @method void Load(string $stylesheetUri)
     * @method void Load(\System\Xml\XmlReader $stylesheet)
     * @method void Load(\System\Xml\XPath\IXPathNavigable $stylesheet, \System\Xml\Xsl\XsltSettings $settings, \System\Xml\XmlResolver $stylesheetResolver)
     * @method void Load(string $stylesheetUri, \System\Xml\Xsl\XsltSettings $settings, \System\Xml\XmlResolver $stylesheetResolver)
     * @method void Load(\System\Xml\XmlReader $stylesheet, \System\Xml\Xsl\XsltSettings $settings, \System\Xml\XmlResolver $stylesheetResolver)
     * @method void Transform(string $inputUri, string $resultsFile)
     * @method void Transform(string $inputUri, \System\Xml\XmlWriter $results)
     * @method void Transform(\System\Xml\XmlReader $input, \System\Xml\XmlWriter $results)
     * @method void Transform(\System\Xml\XPath\IXPathNavigable $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\IO\Stream $results)
     * @method void Transform(\System\Xml\XPath\IXPathNavigable $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\IO\TextWriter $results)
     * @method void Transform(\System\Xml\XPath\IXPathNavigable $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\Xml\XmlWriter $results)
     * @method void Transform(string $inputUri, \System\Xml\Xsl\XsltArgumentList $arguments, \System\IO\Stream $results)
     * @method void Transform(string $inputUri, \System\Xml\Xsl\XsltArgumentList $arguments, \System\IO\TextWriter $results)
     * @method void Transform(string $inputUri, \System\Xml\Xsl\XsltArgumentList $arguments, \System\Xml\XmlWriter $results)
     * @method void Transform(\System\Xml\XmlReader $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\IO\Stream $results)
     * @method void Transform(\System\Xml\XmlReader $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\IO\TextWriter $results)
     * @method void Transform(\System\Xml\XmlReader $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\Xml\XmlWriter $results)
     * @method void Transform(\System\Xml\XmlReader $input, \System\Xml\Xsl\XsltArgumentList $arguments, \System\Xml\XmlWriter $results, \System\Xml\XmlResolver $documentResolver)
     */
    /**
     * @param \System\Xml\XPath\IXPathNavigable $stylesheet
     * @return void
     */
    public function Load($stylesheet) {}

    /**
     * @param \System\Xml\XPath\IXPathNavigable $input
     * @param \System\Xml\XmlWriter $results
     * @return void
     */
    public function Transform($input, $results) {}

}
