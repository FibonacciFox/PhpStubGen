<?php
declare(strict_types=1);

namespace Peachpie\Library\XmlDom;

/**
 * Stub generated from .NET type Peachpie.Library.XmlDom.SimpleXMLIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SimpleXMLIterator provides recursive iteration over all nodes of a  object.
 */
class SimpleXMLIterator extends \Peachpie\Library\XmlDom\SimpleXMLElement implements \Pchp\Library\Spl\RecursiveIterator
{
    /**
     * Returns the current element.
     * @return \Pchp\Core\PhpValue Returns a  object or NULL on failure.
     */
    public function current() {}

    /**
     * Returns a  object containing sub-elements of the current  element.
     * @return \Pchp\Library\Spl\RecursiveIterator
     */
    public function getChildren() {}

    /**
     * Checks whether the current  element has sub-elements (XmlElement).
     * @return bool
     */
    public function hasChildren() {}

    /**
     * Gets the XML tag name of the current element.
     * @return \Pchp\Core\PhpValue Returns the XML tag name of the element referenced by the current  object or FALSE.
     */
    public function key() {}

    /**
     * Moves the  to the next element.
     * @return void
     */
    public function next() {}

    /**
     * Rewinds the  to the first element.
     * @return void
     */
    public function rewind() {}

    /**
     * Checks if the current element is valid after calls to SimpleXMLIterator::rewind() or SimpleXMLIterator::next().
     * @return bool Returns TRUE if the current element is valid, otherwise FALSE
     */
    public function valid() {}

}
