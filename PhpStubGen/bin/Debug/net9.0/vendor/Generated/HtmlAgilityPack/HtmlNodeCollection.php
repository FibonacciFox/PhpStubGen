<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlNodeCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a combined list and collection of HTML nodes.
 */
class HtmlNodeCollection
{
    /**
     * @var int
     * Gets the number of elements actually contained in the list.
     */
    public $Count;

    /**
     * @var bool
     * Is collection read only
     */
    public $IsReadOnly;

    /**
     * @method void Add(\HtmlAgilityPack\HtmlNode $node, bool $setParent)
     * @method bool Remove(int $index)
     * @method \HtmlAgilityPack\HtmlNode FindFirst(\HtmlAgilityPack\HtmlNodeCollection $items, string $name)
     */
    /**
     * Add node to the collection
     * @param \HtmlAgilityPack\HtmlNode $node
     * @return void
     */
    public function Add($node) {}

    /**
     * Clears out the collection of HtmlNodes. Removes each nodes reference to parentnode, nextnode and prevnode
     * @return void
     */
    public function Clear() {}

    /**
     * Gets existence of node in collection
     * @param \HtmlAgilityPack\HtmlNode $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * Copy collection to array
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * Get index of node
     * @param \HtmlAgilityPack\HtmlNode $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * Insert node at index
     * @param int $index
     * @param \HtmlAgilityPack\HtmlNode $node
     * @return void
     */
    public function Insert($index, $node) {}

    /**
     * Remove node
     * @param \HtmlAgilityPack\HtmlNode $item
     * @return bool
     */
    public function Remove($item) {}

    /**
     * Remove  at index
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Get first instance of node with name
     * @param string $name
     * @return \HtmlAgilityPack\HtmlNode
     */
    public function FindFirst($name) {}

    /**
     * Add node to the end of the collection
     * @param \HtmlAgilityPack\HtmlNode $node
     * @return void
     */
    public function Append($node) {}

    /**
     * Get index of node
     * @param \HtmlAgilityPack\HtmlNode $node
     * @return int
     */
    public function GetNodeIndex($node) {}

    /**
     * Add node to the beginning of the collection
     * @param \HtmlAgilityPack\HtmlNode $node
     * @return void
     */
    public function Prepend($node) {}

    /**
     * Replace node at index
     * @param int $index
     * @param \HtmlAgilityPack\HtmlNode $node
     * @return void
     */
    public function Replace($index, $node) {}

}
