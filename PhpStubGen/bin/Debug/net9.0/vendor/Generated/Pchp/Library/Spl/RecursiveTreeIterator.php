<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RecursiveTreeIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows iterating over a  to generate an ASCII graphic tree.
 */
class RecursiveTreeIterator extends \Pchp\Library\Spl\RecursiveIteratorIterator
{
    /**
     * @method void __construct(\Traversable $it, int $flags, int $cit_flags, int $mode)
     */
    /**
     * @param \Traversable $iterator
     * @param int $mode
     * @param int $flags
     * @return void
     */
    public function __construct($iterator, $mode = null, $flags = null) {}

    /**
     * Sets a part of the prefix used in the graphic tree.
     * @param int $part One of the RecursiveTreeIterator::PREFIX_* constants.
     * @param string $prefix The value to assign to the part of the prefix specified in .
     * @return void
     */
    public function setPrefixPart($part, $prefix) {}

    /**
     * Gets the string to place in front of current element.
     * @return string
     */
    public function getPrefix() {}

    /**
     * Sets postfix as used in .
     * @param string $postfix
     * @return void
     */
    public function setPostfix($postfix) {}

    /**
     * Gets the string to place after the current element.
     * @return string
     */
    public function getPostfix() {}

    /**
     * Gets the part of the tree built for the current element.
     * @return string
     */
    public function getEntry() {}

    /**
     * Gets the current element prefixed and postfixed.
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * Gets the current key prefixed and postfixed.
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

}
