<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\XPath;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XPath.SubtreeXPathNavigator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SubtreeXPathNavigator extends \System\Xml\XPath\XPathNavigator
{
    /**
     * @var string
     */
    public $BaseURI;

    /**
     * @var bool
     */
    public $HasAttributes;

    /**
     * @var bool
     */
    public $HasChildren;

    /**
     * @var bool
     */
    public $IsEmptyElement;

    /**
     * @var string
     */
    public $LocalName;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $NamespaceURI;

    /**
     * @var \System\Xml\XmlNameTable
     */
    public $NameTable;

    /**
     * @var \System\Xml\XPath\XPathNodeType
     */
    public $NodeType;

    /**
     * @var string
     */
    public $Prefix;

    /**
     * @var string
     */
    public $Value;

    /**
     * @var string
     */
    public $XmlLang;

    /**
     * @return \System\Xml\XPath\XPathNavigator
     */
    public function Clone() {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $other
     * @return bool
     */
    public function IsSamePosition($other) {}

    /**
     * @param string $id
     * @return bool
     */
    public function MoveToId($id) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $other
     * @return bool
     */
    public function MoveTo($other) {}

    /**
     * @return bool
     */
    public function MoveToFirst() {}

    /**
     * @return bool
     */
    public function MoveToFirstChild() {}

    /**
     * @return bool
     */
    public function MoveToNext() {}

    /**
     * @return bool
     */
    public function MoveToParent() {}

    /**
     * @return bool
     */
    public function MoveToPrevious() {}

    /**
     * @return void
     */
    public function MoveToRoot() {}

    /**
     * @param string $localName
     * @param string $namespaceUri
     * @return string
     */
    public function GetAttribute($localName, $namespaceUri) {}

    /**
     * @param string $localName
     * @param string $namespaceUri
     * @return bool
     */
    public function MoveToAttribute($localName, $namespaceUri) {}

    /**
     * @return bool
     */
    public function MoveToFirstAttribute() {}

    /**
     * @return bool
     */
    public function MoveToNextAttribute() {}

    /**
     * @param string $localName
     * @return string
     */
    public function GetNamespace($localName) {}

    /**
     * @param string $namespace
     * @return bool
     */
    public function MoveToNamespace($namespace) {}

    /**
     * @param \System\Xml\XPath\XPathNamespaceScope $namespaceScope
     * @return bool
     */
    public function MoveToFirstNamespace($namespaceScope) {}

    /**
     * @param \System\Xml\XPath\XPathNamespaceScope $namespaceScope
     * @return bool
     */
    public function MoveToNextNamespace($namespaceScope) {}

}
