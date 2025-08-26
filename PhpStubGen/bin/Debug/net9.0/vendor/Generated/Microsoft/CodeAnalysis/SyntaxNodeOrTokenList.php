<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxNodeOrTokenList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A list of  structures.
 */
class SyntaxNodeOrTokenList extends \System\ValueType
{
    /**
     * @var int
     * Gets the count of nodes in this list
     */
    public $Count;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The absolute span of the list elements in characters, including the leading and trailing trivia of the first and last elements.
     */
    public $FullSpan;

    /**
     * @var \Microsoft\CodeAnalysis\Text\TextSpan
     * The absolute span of the list elements in characters, not including the leading and trailing trivia of the first and last elements.
     */
    public $Span;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Returns the string representation of the nodes and tokens in this list, not including the first node or token's leading trivia and the last node or token's trailing trivia.
     * @return string The string representation of the nodes and tokens in this list, not including the first node or token's leading trivia and the last node or token's trailing trivia.
     */
    public function ToString() {}

    /**
     * Returns the full string representation of the nodes and tokens in this list including the first node or token's leading trivia and the last node or token's trailing trivia.
     * @return string The full string representation of the nodes and tokens in this list including the first node or token's leading trivia and the last node or token's trailing trivia.
     */
    public function ToFullString() {}

    /**
     * Gets the first SyntaxNodeOrToken structure from this list.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrToken
     */
    public function First() {}

    /**
     * Gets the first SyntaxNodeOrToken structure from this list if present, else default(SyntaxNodeOrToken).
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrToken
     */
    public function FirstOrDefault() {}

    /**
     * Gets the last SyntaxNodeOrToken structure from this list.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrToken
     */
    public function Last() {}

    /**
     * Gets the last SyntaxNodeOrToken structure from this list if present, else default(SyntaxNodeOrToken).
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrToken
     */
    public function LastOrDefault() {}

    /**
     * Returns the index from the list for the given .
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrToken $nodeOrToken The node or token to search for in the list.
     * @return int The index of the found nodeOrToken, or -1 if it wasn't found
     */
    public function IndexOf($nodeOrToken) {}

    /**
     * Indicates whether there is any element in the list.
     * @return bool true if there are any elements in the list, else false.
     */
    public function Any() {}

    /**
     * Creates a new  with the specified node or token added to the end.
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrToken $nodeOrToken The node or token to add.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList
     */
    public function Add($nodeOrToken) {}

    /**
     * Creates a new  with the specified node or token inserted at the index.
     * @param int $index The index to insert at.
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrToken $nodeOrToken The node or token to insert.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList
     */
    public function Insert($index, $nodeOrToken) {}

    /**
     * Creates a new  with the element at the specified index removed.
     * @param int $index The index of the element to remove.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList
     */
    public function RemoveAt($index) {}

    /**
     * Creates a new  with the specified element removed.
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrToken $nodeOrTokenInList The element to remove.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList
     */
    public function Remove($nodeOrTokenInList) {}

    /**
     * Creates a new  with the specified element replaced with a new node or token.
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrToken $nodeOrTokenInList The element to replace.
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrToken $newNodeOrToken The new node or token.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList
     */
    public function Replace($nodeOrTokenInList, $newNodeOrToken) {}

    /**
     * Gets the enumerator.
     * @return \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList\Enumerator
     */
    public function GetEnumerator() {}

    /**
     * Indicates whether the current object is equal to another object of the same type.
     * @param \Microsoft\CodeAnalysis\SyntaxNodeOrTokenList $other An object to compare with this object.
     * @return bool true if the current object is equal to the  parameter; otherwise, false.
     */
    public function Equals($other) {}

    /**
     * Returns a hash code for this instance.
     * @return int A hash code for this instance, suitable for use in hashing algorithms and data structures like a hash table.
     */
    public function GetHashCode() {}

}
