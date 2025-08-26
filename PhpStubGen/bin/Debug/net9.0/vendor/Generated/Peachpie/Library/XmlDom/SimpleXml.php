<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.SimpleXml
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains implementation of SimpleXML functions.
 */
abstract class SimpleXml
{
    /**
     * Loads an XML file into an object.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $fileName The file name.
     * @param string $className The name of the class whose instance should be returned (must extend ).
     * @param int $options Additional parameters (unsupported).
     * @return \Peachpie\Library\XmlDom\SimpleXMLElement An instance of  or of the class specified by , or false on error.
     */
    public static function simplexml_load_file($ctx, $fileName, $className = null, $options = null) {}

    /**
     * Loads a string of XML into an object.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $data The XML string.
     * @param string $className The name of the class whose instance should be returned (must extend ).
     * @param int $options Additional parameters (unsupported).
     * @return \Peachpie\Library\XmlDom\SimpleXMLElement An instance of  or of the class specified by , or false on error.
     */
    public static function simplexml_load_string($ctx, $data, $className = null, $options = null) {}

    /**
     * Converts a  object to a .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \Peachpie\Library\XmlDom\DOMNode $node A .
     * @param string $className The name of the class whose instance should be returned (must extend ).
     * @return \Peachpie\Library\XmlDom\SimpleXMLElement An instance of  or of the class specified by , or false on error.
     */
    public static function simplexml_import_dom($ctx, $node, $className = null) {}

}
