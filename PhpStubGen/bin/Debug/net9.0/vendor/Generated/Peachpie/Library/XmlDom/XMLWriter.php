<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.XMLWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This extension represents a writer that provides a non-cached, forward-only means of generating streams or files containing XML data.
 */
class XMLWriter implements \System\IDisposable
{
    /**
     * @method bool writeDtdEntity(string $name, string $content, bool $pe, string $pubid, string $sysid, string $ndataid)
     * @method bool writeDtdEntity(string $name, string $content, bool $pe, string $pubid, string $sysid)
     */
    /**
     * @return bool
     */
    public function endAttribute() {}

    /**
     * @return bool
     */
    public function endCdata() {}

    /**
     * @return bool
     */
    public function endComment() {}

    /**
     * @return bool
     */
    public function endDocument() {}

    /**
     * @return bool
     */
    public function endDtdAttlist() {}

    /**
     * @return bool
     */
    public function endDtdElement() {}

    /**
     * @return bool
     */
    public function endDtdEntity() {}

    /**
     * @return bool
     */
    public function endDtd() {}

    /**
     * @return bool
     */
    public function endElement() {}

    /**
     * @return bool
     */
    public function endPi() {}

    /**
     * @param bool $empty
     * @return \Pchp\Core\PhpValue
     */
    public function flush($empty = null) {}

    /**
     * @return bool
     */
    public function fullEndElement() {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @return bool
     */
    public function openMemory($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $uri
     * @return bool
     */
    public function openUri($ctx, $uri) {}

    /**
     * @param bool $flush
     * @return \Pchp\Core\PhpString
     */
    public function outputMemory($flush = null) {}

    /**
     * @param string $indentString
     * @return bool
     */
    public function setIndentString($indentString) {}

    /**
     * @param bool $indent
     * @return bool
     */
    public function setIndent($indent) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @return bool
     */
    public function startAttributeNs($prefix, $name, $uri) {}

    /**
     * @param string $name
     * @return bool
     */
    public function startAttribute($name) {}

    /**
     * @return bool
     */
    public function startCdata() {}

    /**
     * @return bool
     */
    public function startComment() {}

    /**
     * @param string $version
     * @param string $encoding
     * @param string $standalone
     * @return bool
     */
    public function startDocument($version = null, $encoding = null, $standalone = null) {}

    /**
     * @param string $name
     * @return bool
     */
    public function startDtdAttlist($name) {}

    /**
     * @param string $qualifiedName
     * @return bool
     */
    public function startDtdElement($qualifiedName) {}

    /**
     * @param string $name
     * @param bool $isparam
     * @return bool
     */
    public function startDtdEntity($name, $isparam) {}

    /**
     * @param string $qualifiedName
     * @param string $publicId
     * @param string $systemId
     * @return bool
     */
    public function startDtd($qualifiedName, $publicId = null, $systemId = null) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @return bool
     */
    public function startElementNs($prefix, $name, $uri) {}

    /**
     * @param string $name
     * @return bool
     */
    public function startElement($name) {}

    /**
     * @param string $target
     * @return bool
     */
    public function startPi($target) {}

    /**
     * @param string $content
     * @return bool
     */
    public function text($content) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @param string $content
     * @return bool
     */
    public function writeAttributeNs($prefix, $name, $uri, $content) {}

    /**
     * @param string $name
     * @param string $content
     * @return bool
     */
    public function writeAttribute($name, $content) {}

    /**
     * @param string $content
     * @return bool
     */
    public function writeCdata($content) {}

    /**
     * @param string $content
     * @return bool
     */
    public function writeComment($content) {}

    /**
     * @param string $name
     * @param string $content
     * @return bool
     */
    public function writeDtdAttlist($name, $content) {}

    /**
     * @param string $name
     * @param string $content
     * @return bool
     */
    public function writeDtdElement($name, $content) {}

    /**
     * @param string $name
     * @param string $content
     * @param bool $pe
     * @return bool
     */
    public function writeDtdEntity($name, $content, $pe = null) {}

    /**
     * @param string $name
     * @param string $publicId
     * @param string $systemId
     * @param string $subset
     * @return bool
     */
    public function writeDtd($name, $publicId = null, $systemId = null, $subset = null) {}

    /**
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @param string $content
     * @return bool
     */
    public function writeElementNs($prefix, $name, $uri, $content = null) {}

    /**
     * @param string $name
     * @param string $content
     * @return bool
     */
    public function writeElement($name, $content = null) {}

    /**
     * @param string $target
     * @param string $content
     * @return bool
     */
    public function writePi($target, $content) {}

    /**
     * @param string $content
     * @return bool
     */
    public function writeRaw($content) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
