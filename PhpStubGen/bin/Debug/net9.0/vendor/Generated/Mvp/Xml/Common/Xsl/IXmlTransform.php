<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\Xsl;

/**
 * Stub generated from .NET type Mvp.Xml.Common.Xsl.IXmlTransform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IXmlTransform
{
    /**
     * @property \System\Xml\XmlWriterSettings $OutputSettings
     */
    /**
     * @param \Mvp\Xml\Common\Xsl\XmlInput $defaulDocument
     * @param \System\Xml\Xsl\XsltArgumentList $args
     * @param \Mvp\Xml\Common\Xsl\XmlOutput $output
     * @return \Mvp\Xml\Common\Xsl\XmlOutput
     */
    public function Transform($defaulDocument, $args, $output);

}
