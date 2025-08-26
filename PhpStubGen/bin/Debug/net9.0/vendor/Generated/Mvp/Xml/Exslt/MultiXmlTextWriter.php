<?php
declare(strict_types=1);

namespace Mvp\Xml\Exslt;

/**
 * Stub generated from .NET type Mvp.Xml.Exslt.MultiXmlTextWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MultiXmlTextWriter extends \System\Xml\XmlTextWriter
{
    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @return void
     */
    public function WriteStartElement($prefix, $localName, $ns) {}

    /**
     * @return void
     */
    public function WriteEndElement() {}

    /**
     * @return void
     */
    public function WriteFullEndElement() {}

    /**
     * @param string $prefix
     * @param string $localName
     * @param string $ns
     * @return void
     */
    public function WriteStartAttribute($prefix, $localName, $ns) {}

    /**
     * @return void
     */
    public function WriteEndAttribute() {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteComment($text) {}

    /**
     * @param string $name
     * @param string $text
     * @return void
     */
    public function WriteProcessingInstruction($name, $text) {}

    /**
     * @param string $text
     * @return void
     */
    public function WriteString($text) {}

}
