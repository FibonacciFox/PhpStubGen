<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.XMLWriterFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XMLWriterFunctions
{
    /**
     * @method bool xmlwriter_write_dtd_entity(\Pchp\Core\PhpResource $xmlwriter, string $name, string $content, bool $pe, string $pubid, string $sysid)
     * @method bool xmlwriter_write_dtd_entity(\Pchp\Core\PhpResource $xmlwriter, string $name, string $content, bool $pe, string $pubid, string $sysid, string $ndataid)
     */
    /**
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpResource
     */
    public static function xmlwriter_open_memory($ctx) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $uri
     * @return \Pchp\Core\PhpResource
     */
    public static function xmlwriter_open_uri($ctx, $uri) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param bool $flush
     * @return \Pchp\Core\PhpString
     */
    public static function xmlwriter_output_memory($xmlwriter, $flush = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_attribute($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_cdata($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_comment($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_document($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_dtd_attlist($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_dtd_element($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_dtd_entity($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_dtd($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_element($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_end_pi($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param bool $empty
     * @return \Pchp\Core\PhpValue
     */
    public static function xmlwriter_flush($xmlwriter, $empty = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_full_end_element($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $indentString
     * @return bool
     */
    public static function xmlwriter_set_indent_string($xmlwriter, $indentString) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param bool $indent
     * @return bool
     */
    public static function xmlwriter_set_indent($xmlwriter, $indent) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @return bool
     */
    public static function xmlwriter_start_attribute_ns($xmlwriter, $prefix, $name, $uri) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @return bool
     */
    public static function xmlwriter_start_attribute($xmlwriter, $name) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_start_cdata($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @return bool
     */
    public static function xmlwriter_start_comment($xmlwriter) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $version
     * @param string $encoding
     * @param string $standalone
     * @return bool
     */
    public static function xmlwriter_start_document($xmlwriter, $version = null, $encoding = null, $standalone = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @return bool
     */
    public static function xmlwriter_start_dtd_attlist($xmlwriter, $name) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @return bool
     */
    public static function xmlwriter_start_dtd_element($xmlwriter, $name) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param bool $isparam
     * @return bool
     */
    public static function xmlwriter_start_dtd_entity($xmlwriter, $name, $isparam) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $qualifiedName
     * @param string $publicId
     * @param string $systemId
     * @return bool
     */
    public static function xmlwriter_start_dtd($xmlwriter, $qualifiedName, $publicId = null, $systemId = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @return bool
     */
    public static function xmlwriter_start_element_ns($xmlwriter, $prefix, $name, $uri) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @return bool
     */
    public static function xmlwriter_start_element($xmlwriter, $name) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $target
     * @return bool
     */
    public static function xmlwriter_start_pi($xmlwriter, $target) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_text($xmlwriter, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_attribute_ns($xmlwriter, $prefix, $name, $uri, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param string $value
     * @return bool
     */
    public static function xmlwriter_write_attribute($xmlwriter, $name, $value) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_cdata($xmlwriter, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_comment($xmlwriter, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_dtd_attlist($xmlwriter, $name, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_dtd_element($xmlwriter, $name, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param string $content
     * @param bool $pe
     * @return bool
     */
    public static function xmlwriter_write_dtd_entity($xmlwriter, $name, $content, $pe = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param string $publicId
     * @param string $systemId
     * @param string $subset
     * @return bool
     */
    public static function xmlwriter_write_dtd($xmlwriter, $name, $publicId = null, $systemId = null, $subset = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $prefix
     * @param string $name
     * @param string $uri
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_element_ns($xmlwriter, $prefix, $name, $uri, $content = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $name
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_element($xmlwriter, $name, $content = null) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $target
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_pi($xmlwriter, $target, $content) {}

    /**
     * @param \Pchp\Core\PhpResource $xmlwriter
     * @param string $content
     * @return bool
     */
    public static function xmlwriter_write_raw($xmlwriter, $content) {}

}
