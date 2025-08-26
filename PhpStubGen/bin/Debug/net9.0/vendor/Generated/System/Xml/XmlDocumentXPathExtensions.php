<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlDocumentXPathExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XmlDocumentXPathExtensions
{
    /**
     * @method \System\Xml\XmlNodeList SelectNodes(\System\Xml\XmlNode $node, string $xpath, \System\Xml\XmlNamespaceManager $nsmgr)
     * @method \System\Xml\XmlNode SelectSingleNode(\System\Xml\XmlNode $node, string $xpath, \System\Xml\XmlNamespaceManager $nsmgr)
     * @method \System\Xml\XPath\XPathNavigator CreateNavigator(\System\Xml\XmlDocument $document)
     * @method \System\Xml\XPath\XPathNavigator CreateNavigator(\System\Xml\XmlDocument $document, \System\Xml\XmlNode $node)
     */
    /**
     * @param \System\Xml\XmlNode $node
     * @param string $xpath
     * @return \System\Xml\XmlNodeList
     */
    public static function SelectNodes($node, $xpath) {}

    /**
     * @param \System\Xml\XmlNode $node
     * @param string $xpath
     * @return \System\Xml\XmlNode
     */
    public static function SelectSingleNode($node, $xpath) {}

    /**
     * @param \System\Xml\XmlNode $node
     * @return \System\Xml\XPath\XPathNavigator
     */
    public static function CreateNavigator($node) {}

    /**
     * @param \System\Xml\XmlNode $node
     * @return \System\Xml\XPath\IXPathNavigable
     */
    public static function ToXPathNavigable($node) {}

}
