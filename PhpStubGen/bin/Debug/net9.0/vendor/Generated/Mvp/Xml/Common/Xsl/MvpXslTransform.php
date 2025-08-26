<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\Xsl;

/**
 * Stub generated from .NET type Mvp.Xml.Common.Xsl.MvpXslTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MvpXslTransform implements \Mvp\Xml\Common\Xsl\IXmlTransform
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
     * @var bool
     */
    public $EnforceXHTMLOutput;

    /**
     * @var bool
     */
    public $SupportCharacterMaps;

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
     * @method \Mvp\Xml\Common\Xsl\XmlOutput Transform(\Mvp\Xml\Common\Xsl\XmlInput $input, \System\Xml\Xsl\XsltArgumentList $arguments, \Mvp\Xml\Common\Xsl\XmlOutput $output)
     * @method \System\Xml\XmlReader Transform(\Mvp\Xml\Common\Xsl\XmlInput $input, \System\Xml\Xsl\XsltArgumentList $arguments, bool $multiThread, int $initialBufferSize)
     * @method \System\Xml\Xsl\XsltArgumentList AddExsltExtensionObjects(\System\Xml\Xsl\XsltArgumentList $list, \Mvp\Xml\Exslt\ExsltFunctionNamespace $supportedFunctions)
     */
    /**
     * @param \System\Xml\XPath\IXPathNavigable $stylesheet
     * @return void
     */
    public function Load($stylesheet) {}

    /**
     * @param \Mvp\Xml\Common\Xsl\XmlInput $input
     * @param \System\Xml\Xsl\XsltArgumentList $arguments
     * @return \System\Xml\XmlReader
     */
    public function Transform($input, $arguments) {}

    /**
     * @param \System\Xml\Xsl\XsltArgumentList $list
     * @return \System\Xml\Xsl\XsltArgumentList
     */
    public static function AddExsltExtensionObjects($list) {}

    /**
     * @return \System\Xml\XmlWriterSettings
     */
    public function get_OutputSettings() {}

}
