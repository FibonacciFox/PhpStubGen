<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RecursiveRegexIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This recursive iterator can filter another recursive iterator via a regular expression.
 */
class RecursiveRegexIterator extends \Pchp\Library\Spl\RegexIterator implements \Pchp\Library\Spl\RecursiveIterator
{
    /**
     * @method void __construct(\Pchp\Library\Spl\RecursiveIterator $iterator, string $regex, int $mode, int $flags, int $preg_flags)
     */
    /**
     * @param \Iterator $iterator
     * @param string $regex
     * @param int $mode
     * @param int $flags
     * @param int $preg_flags
     * @return void
     */
    public function __construct($iterator, $regex, $mode, $flags, $preg_flags) {}

    /**
     * @return bool
     */
    public function accept() {}

    /**
     * Returns an iterator for the current iterator entry.
     * @return \Pchp\Library\Spl\RecursiveIterator
     */
    public function getChildren() {}

    /**
     * Returns whether an iterator can be obtained for the current entry.
     * @return bool
     */
    public function hasChildren() {}

}
