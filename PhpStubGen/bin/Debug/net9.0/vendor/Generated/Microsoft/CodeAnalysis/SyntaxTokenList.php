<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxTokenList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a read-only list of .
 */
class SyntaxTokenList extends \System\ValueType
{
    /**
     * @var int
     * Returns the number of tokens in the list.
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
     * Returns the string representation of the tokens in this list, not including the first token's leading trivia and the last token's trailing trivia.
     * @return string The string representation of the tokens in this list, not including the first token's leading trivia and the last token's trailing trivia.
     */
    public function ToString() {}

    /**
     * Returns the full string representation of the tokens in this list including the first token's leading trivia and the last token's trailing trivia.
     * @return string The full string representation of the tokens in this list including the first token's leading trivia and the last token's trailing trivia.
     */
    public function ToFullString() {}

    /**
     * Returns the first token in the list.
     * @return \Microsoft\CodeAnalysis\SyntaxToken The first token in the list.
     */
    public function First() {}

    /**
     * Returns the last token in the list.
     * @return \Microsoft\CodeAnalysis\SyntaxToken The last token in the list.
     */
    public function Last() {}

    /**
     * Tests whether the list is non-empty.
     * @return bool True if the list contains any tokens.
     */
    public function Any() {}

    /**
     * Returns a list which contains all elements of  in reversed order.
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList\Reversed which contains all elements of  in reversed order
     */
    public function Reverse() {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxToken $tokenInList
     * @return int
     */
    public function IndexOf($tokenInList) {}

    /**
     * Creates a new  with the specified token added to the end.
     * @param \Microsoft\CodeAnalysis\SyntaxToken $token The token to add.
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList
     */
    public function Add($token) {}

    /**
     * Creates a new  with the specified token insert at the index.
     * @param int $index The index to insert the new token.
     * @param \Microsoft\CodeAnalysis\SyntaxToken $token The token to insert.
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList
     */
    public function Insert($index, $token) {}

    /**
     * Creates a new  with the token at the specified index removed.
     * @param int $index The index of the token to remove.
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList
     */
    public function RemoveAt($index) {}

    /**
     * Creates a new  with the specified token removed.
     * @param \Microsoft\CodeAnalysis\SyntaxToken $tokenInList The token to remove.
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList
     */
    public function Remove($tokenInList) {}

    /**
     * Creates a new  with the specified token replaced with a new token.
     * @param \Microsoft\CodeAnalysis\SyntaxToken $tokenInList The token to replace.
     * @param \Microsoft\CodeAnalysis\SyntaxToken $newToken The new token.
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList
     */
    public function Replace($tokenInList, $newToken) {}

    /**
     * Returns an enumerator for the tokens in the
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList\Enumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxTokenList $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * Serves as a hash function for the
     * @return int
     */
    public function GetHashCode() {}

    /**
     * Create a new Token List
     * @param \Microsoft\CodeAnalysis\SyntaxToken $token Element of the return Token List
     * @return \Microsoft\CodeAnalysis\SyntaxTokenList
     */
    public static function Create($token) {}

}
