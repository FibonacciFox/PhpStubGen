<?php
declare(strict_types=1);

namespace HtmlAgilityPack;

/**
 * Stub generated from .NET type HtmlAgilityPack.HtmlAttributeCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a combined list and collection of HTML nodes.
 */
class HtmlAttributeCollection
{
    /**
     * @var int
     * Gets the number of elements actually contained in the list.
     */
    public $Count;

    /**
     * @var bool
     * Gets readonly status of colelction
     */
    public $IsReadOnly;

    /**
     * @method void Add(string $name, string $value)
     * @method bool Contains(string $name)
     * @method \HtmlAgilityPack\HtmlAttribute Append(string $name)
     * @method \HtmlAgilityPack\HtmlAttribute Append(string $name, string $value)
     * @method void Remove(\HtmlAgilityPack\HtmlAttribute $attribute)
     * @method void Remove(string $name)
     */
    /**
     * Adds supplied item to collection
     * @param \HtmlAgilityPack\HtmlAttribute $item
     * @return void
     */
    public function Add($item) {}

    /**
     * Retreives existence of supplied item
     * @param \HtmlAgilityPack\HtmlAttribute $item
     * @return bool
     */
    public function Contains($item) {}

    /**
     * Copies collection to array
     * @param array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * Retrieves the index for the supplied item, -1 if not found
     * @param \HtmlAgilityPack\HtmlAttribute $item
     * @return int
     */
    public function IndexOf($item) {}

    /**
     * Inserts given item into collection at supplied index
     * @param int $index
     * @param \HtmlAgilityPack\HtmlAttribute $item
     * @return void
     */
    public function Insert($index, $item) {}

    /**
     * Removes the attribute at the specified index.
     * @param int $index The index of the attribute to remove.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Inserts the specified attribute as the last attribute in the collection.
     * @param \HtmlAgilityPack\HtmlAttribute $newAttribute The attribute to insert. May not be null.
     * @return \HtmlAgilityPack\HtmlAttribute The appended attribute.
     */
    public function Append($newAttribute) {}

    /**
     * Inserts the specified attribute as the first node in the collection.
     * @param \HtmlAgilityPack\HtmlAttribute $newAttribute The attribute to insert. May not be null.
     * @return \HtmlAgilityPack\HtmlAttribute The prepended attribute.
     */
    public function Prepend($newAttribute) {}

    /**
     * Removes all attributes from the collection
     * @return void
     */
    public function Remove() {}

    /**
     * Remove all attributes in the list.
     * @return void
     */
    public function RemoveAll() {}

}
