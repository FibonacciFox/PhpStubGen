<?php
declare(strict_types=1);

namespace System\Xml;

/**
 * Stub generated from .NET type System.Xml.XmlNamespaceManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlNamespaceManager implements \System\Xml\IXmlNamespaceResolver, \System\Collections\IEnumerable
{
    /**
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var string
     */
    public $DefaultNamespace;

    /**
     * @return void
     */
    public function PushScope() {}

    /**
     * @return bool
     */
    public function PopScope() {}

    /**
     * @param string $prefix
     * @param string $uri
     * @return void
     */
    public function AddNamespace($prefix, $uri) {}

    /**
     * @param string $prefix
     * @param string $uri
     * @return void
     */
    public function RemoveNamespace($prefix, $uri) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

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
     * @param string $prefix
     * @return bool
     */
    public function HasNamespace($prefix) {}

}
