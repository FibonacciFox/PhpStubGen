<?php
declare(strict_types=1);

namespace System\Xml\XPath;

/**
 * Stub generated from .NET type System.Xml.XPath.XPathNodeIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class XPathNodeIterator implements \System\ICloneable, \System\Collections\IEnumerable
{
    /**
     * @var \System\Xml\XPath\XPathNavigator
     */
    public $Current;

    /**
     * @var int
     */
    public $CurrentPosition;

    /**
     * @var int
     */
    public $Count;

    /**
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function Clone() {}

    /**
     * @return bool
     */
    public function MoveNext() {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

}
