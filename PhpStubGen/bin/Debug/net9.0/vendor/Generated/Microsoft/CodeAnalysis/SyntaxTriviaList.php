<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxTriviaList
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a read-only list of .
 */
class SyntaxTriviaList extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public static $Empty;

    /**
     * @var int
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
     * @param int $index
     * @return \Microsoft\CodeAnalysis\SyntaxTrivia
     */
    public function ElementAt($index) {}

    /**
     * Returns the first trivia in the list.
     * @return \Microsoft\CodeAnalysis\SyntaxTrivia The first trivia in the list.
     */
    public function First() {}

    /**
     * Returns the last trivia in the list.
     * @return \Microsoft\CodeAnalysis\SyntaxTrivia The last trivia in the list.
     */
    public function Last() {}

    /**
     * Does this list have any items.
     * @return bool
     */
    public function Any() {}

    /**
     * Returns a list which contains all elements of  in reversed order.
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList\Reversed which contains all elements of  in reversed order
     */
    public function Reverse() {}

    /**
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList\Enumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $triviaInList
     * @return int
     */
    public function IndexOf($triviaInList) {}

    /**
     * Creates a new  with the specified trivia added to the end.
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $trivia The trivia to add.
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public function Add($trivia) {}

    /**
     * Creates a new  with the specified trivia inserted at the index.
     * @param int $index The index in the list to insert the trivia at.
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $trivia The trivia to insert.
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public function Insert($index, $trivia) {}

    /**
     * Creates a new  with the element at the specified index removed.
     * @param int $index The index identifying the element to remove.
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public function RemoveAt($index) {}

    /**
     * Creates a new  with the specified element removed.
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $triviaInList The trivia element to remove.
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public function Remove($triviaInList) {}

    /**
     * Creates a new  with the specified element replaced with new trivia.
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $triviaInList The trivia element to replace.
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $newTrivia The trivia to replace the element with.
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public function Replace($triviaInList, $newTrivia) {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxTriviaList $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return string
     */
    public function ToFullString() {}

    /**
     * @param \Microsoft\CodeAnalysis\SyntaxTrivia $trivia
     * @return \Microsoft\CodeAnalysis\SyntaxTriviaList
     */
    public static function Create($trivia) {}

}
