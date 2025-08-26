<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.RegexIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This iterator can be used to filter another iterator based on a regular expression.
 */
class RegexIterator extends \Pchp\Library\Spl\FilterIterator
{
    /**
     * @method void __construct(\Iterator $iterator, string $regex, int $mode, int $flags, int $preg_flags)
     */
    /**
     * @param \Traversable $iterator
     * @param string $classname
     * @return void
     */
    public function __construct($iterator, $classname = null) {}

    /**
     * Returns the set flags.
     * @return int
     */
    public function getFlags() {}

    /**
     * Returns the operation mode.
     * @return int
     */
    public function getMode() {}

    /**
     * Returns a bitmask of the regular expression flags.
     * @return int
     */
    public function getPregFlags() {}

    /**
     * Returns current regular expression.
     * @return string
     */
    public function getRegex() {}

    /**
     * Sets the flags.
     * @param int $flags is supported.
     * @return void
     */
    public function setFlags($flags) {}

    /**
     * Sets the operation mode.
     * @param int $mode
     * @return void
     */
    public function setMode($mode) {}

    /**
     * Sets the regular expression flags.
     * @param int $preg_flags
     * @return void
     */
    public function setPregFlags($preg_flags) {}

    /**
     * Matches (string)  (or  if the  flag is set) against the regular expression.
     * @return bool
     */
    public function accept() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

}
