<?php
declare(strict_types=1);

namespace Mvp\Xml\XPointer;

/**
 * Stub generated from .NET type Mvp.Xml.XPointer.Pointer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Pointer
{
    /**
     * @param string $xpointer
     * @return \Mvp\Xml\XPointer\Pointer
     */
    public static function Compile($xpointer) {}

    /**
     * @param \System\Xml\XPath\XPathNavigator $nav
     * @return \System\Xml\XPath\XPathNodeIterator
     */
    public function Evaluate($nav) {}

}
