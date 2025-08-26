<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ChildSyntaxList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ChildSyntaxList extends \System\ValueType
{
    /**
     * @var int
     * Gets the number of children contained in the .
     */
    public $Count;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\ChildSyntaxList $other)
     */
    /**
     * @return bool
     */
    public function Any() {}

    /**
     * Returns the first child in the list.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrToken The first child in the list.
     */
    public function First() {}

    /**
     * Returns the last child in the list.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrToken The last child in the list.
     */
    public function Last() {}

    /**
     * Returns a list which contains all children of  in reversed order.
     * @return \Microsoft\CodeAnalysis\ChildSyntaxList\Reversed which contains all children of  in reversed order
     */
    public function Reverse() {}

    /**
     * Returns an enumerator that iterates through the .
     * @return \Microsoft\CodeAnalysis\ChildSyntaxList\Enumerator A  for the .
     */
    public function GetEnumerator() {}

    /**
     * Determines whether the specified object is equal to the current instance.
     * @param \System\Object $obj The object to be compared with the current instance.
     * @return bool true if the specified object is a  structure and is equal to the current instance; otherwise, false.
     */
    public function Equals($obj) {}

    /**
     * Returns the hash code for the current instance.
     * @return int A 32-bit signed integer hash code.
     */
    public function GetHashCode() {}

}
