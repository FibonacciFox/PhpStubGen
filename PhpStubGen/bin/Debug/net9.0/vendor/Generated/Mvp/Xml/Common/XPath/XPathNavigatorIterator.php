<?php
declare(strict_types=1);

namespace Mvp\Xml\Common\XPath;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XPath.XPathNavigatorIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XPathNavigatorIterator extends \System\Xml\XPath\XPathNodeIterator
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var \System\Xml\XPath\XPathNavigator
     */
    public $Current;

    /**
     * @var int
     */
    public $CurrentPosition;

    /**
     * @method void Add(\System\Xml\XPath\XPathNodeIterator $iterator)
     */
    /**
     * @param \System\Xml\XPath\XPathNavigator $navigator
     * @return void
     */
    public function Add($navigator) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $value
     * @return bool
     */
    public function Contains($value) {}

    /**
     * @param string $value
     * @return bool
     */
    public function ContainsValue($value) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function Clone() {}

    /**
     * @return bool
     */
    public function MoveNext() {}

}
